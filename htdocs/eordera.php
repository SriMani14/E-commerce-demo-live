<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/db.php';

$conn = db_connect();
if ($conn->connect_error) {
   die("Connection failed: " . $conn->connect_error);
}
if (isset($_GET['ajax']) && $_GET['ajax'] === "getorders") {
   $limit = 10;
   $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
   $offset = ($page - 1) * $limit;

   $order_filter = $_GET['order_filter'] ?? '';
   $payment_filter = $_GET['payment_filter'] ?? '';
   $soi = $_GET['soi'] ?? '';


   $id_query = "SELECT DISTINCT eo.order_id 
                    FROM euser_order eo
                    LEFT JOIN eorder_summary es ON eo.order_id = es.order_id
                    WHERE 1=1";

   $params = [];
   $types = '';

   if ($order_filter !== '') {
      $id_query .= " AND eo.status = ?";
      $params[] = $order_filter;
      $types .= 's';
   }

   if ($payment_filter !== '') {
      $id_query .= " AND es.price_status = ?";
      $params[] = $payment_filter;
      $types .= 's';
   }

   if ($soi !== '') {
      $id_query .= " AND eo.order_id LIKE ?";
      $params[] = "%$soi%";
      $types .= 's';
   }

   $id_query .= " ORDER BY eo.order_id DESC LIMIT ? OFFSET ?";
   $params[] = $limit;
   $params[] = $offset;
   $types .= 'ii';

   $stmt = $conn->prepare($id_query);
   $stmt->bind_param($types, ...$params);
   $stmt->execute();
   $res = $stmt->get_result();

   $order_ids = [];
   while ($row = $res->fetch_assoc()) {
      $order_ids[] = $row['order_id'];
   }
   $stmt->close();

   if (empty($order_ids)) {
      echo json_encode(['orders' => [], 'total_pages' => 0]);
      exit;
   }


   $placeholders = implode(',', array_fill(0, count($order_ids), '?'));
   $types = str_repeat('i', count($order_ids));

   $query = "SELECT * FROM euser_order WHERE order_id IN ($placeholders) ORDER BY order_id DESC";
   $stmt = $conn->prepare($query);
   $stmt->bind_param($types, ...$order_ids);
   $stmt->execute();
   $result = $stmt->get_result();

   $orders = [];
   while ($row = $result->fetch_assoc()) {
      $order_id = $row['order_id'];

      if (!isset($orders[$order_id])) {
         $s2 = $conn->prepare("SELECT final_price, price_status FROM eorder_summary WHERE order_id=?");
         $s2->bind_param("i", $order_id);
         $s2->execute();
         $summary = $s2->get_result()->fetch_assoc();
         $s2->close();

         $final_price = $summary ? $summary["final_price"] : 0;
         $price_status = $summary ? $summary["price_status"] : '';

         $orders[$order_id] = [
            "user_id" => $row["user_id"],
            "product_names" => [],
            "statuses" => [],
            "order_date" => $row["order_date"],
            "final_price" => $final_price,
            "price_status" => $price_status
         ];
      }

      $orders[$order_id]["product_names"][] = $row["product_name"];
      $orders[$order_id]["statuses"][] = $row["status"];
   }


   foreach ($orders as $id => $order) {
      if (in_array('pending', $order['statuses']))
         $orders[$id]['status'] = 'pending';
      elseif (in_array('delivered', $order['statuses']))
         $orders[$id]['status'] = 'delivered';
      elseif (in_array('rejected', $order['statuses']))
         $orders[$id]['status'] = 'rejected';
      else
         $orders[$id]['status'] = $order['statuses'][0];
   }


   $count_query = "SELECT COUNT(DISTINCT eo.order_id) as total 
                        FROM euser_order eo
                        LEFT JOIN eorder_summary es ON eo.order_id = es.order_id
                        WHERE 1=1";

   $count_params = [];
   $count_types = '';

   if ($order_filter !== '') {
      $count_query .= " AND eo.status = ?";
      $count_params[] = $order_filter;
      $count_types .= 's';
   }

   if ($payment_filter !== '') {
      $count_query .= " AND es.price_status = ?";
      $count_params[] = $payment_filter;
      $count_types .= 's';
   }

   if ($soi !== '') {
      $count_query .= " AND eo.order_id LIKE ?";
      $count_params[] = "%$soi%";
      $count_types .= 's';
   }

   $count_stmt = $conn->prepare($count_query);
   if (!empty($count_params))
      $count_stmt->bind_param($count_types, ...$count_params);
   $count_stmt->execute();
   $total_orders = $count_stmt->get_result()->fetch_assoc()['total'];
   $count_stmt->close();

   $total_pages = ceil($total_orders / $limit);

   echo json_encode([
      'orders' => $orders,
      'total_pages' => $total_pages
   ]);
   exit;
}


if (isset($_GET['ajax']) && $_GET['ajax'] === 'status') {

   $order_id = $_GET['order_id'];

   // Fetch order status
   $stmt = $conn->prepare("SELECT id, product_id,product_name,product_image,quantity,status FROM euser_order WHERE order_id=?");
   $stmt->bind_param("i", $order_id);
   $stmt->execute();
   $status_data = $stmt->get_result();
   $statustab = [];
   while ($row = $status_data->fetch_assoc()) {
      $statustab[] = $row;
   }

   // Fetch payment status
   $stmt2 = $conn->prepare("SELECT price_status FROM eorder_summary WHERE order_id=? LIMIT 1");
   $stmt2->bind_param("i", $order_id);
   $stmt2->execute();
   $payment_data = $stmt2->get_result()->fetch_assoc();

   echo json_encode([
      "status" => $statustab,
      "payment_status" => $payment_data['price_status']
   ]);
   exit;
}
if (isset($_POST['ajax']) && $_POST['ajax'] === 'editsub') {

   header('Content-Type: application/json');

   $order_id = (int) $_POST['order_id'];
   $items = json_decode($_POST['items'], true);
   $payment_status = $_POST['payment_status'];

   if (empty($items)) {
      echo json_encode(["success" => false, "message" => "No items provided"]);
      exit;
   }

   $conn->begin_transaction();

   try {
      foreach ($items as $item) {

         $item_id = (int) $item['id'];
         $newStatus = $item['status'];

         // Fetch current item data
         $stmt = $conn->prepare("
                SELECT status, product_id, quantity, price, discount_price
                FROM euser_order WHERE id=? LIMIT 1
            ");
         $stmt->bind_param("i", $item_id);
         $stmt->execute();
         $row = $stmt->get_result()->fetch_assoc();
         $stmt->close();

         if (!$row)
            throw new Exception("Invalid item");

         $oldStatus = $row['status'];
         $product_id = $row['product_id'];
         $qty = $row['quantity'];


         $stmt = $conn->prepare("UPDATE euser_order SET status=? WHERE id=?");
         $stmt->bind_param("si", $newStatus, $item_id);
         if (!$stmt->execute())
            throw new Exception("Status update failed");
         $stmt->close();


         if ($oldStatus === 'pending' && $newStatus === 'rejected') {
            $conn->query("UPDATE eadmin SET quantity = quantity + $qty WHERE product_id = $product_id");
         } elseif ($oldStatus === 'rejected' && $newStatus === 'pending') {
            $conn->query("UPDATE eadmin SET quantity = quantity - $qty WHERE product_id = $product_id");
         } elseif ($oldStatus === 'pending' && $newStatus === 'delivered') {
            $conn->query("UPDATE eadmin SET quantity = quantity - $qty, sales_quantity = sales_quantity + $qty WHERE product_id = $product_id");
         } elseif ($oldStatus === 'delivered' && $newStatus === 'pending') {
            $conn->query("UPDATE eadmin SET quantity = quantity + $qty, sales_quantity = GREATEST(sales_quantity - $qty, 0) WHERE product_id = $product_id");
         } elseif ($oldStatus === 'rejected' && $newStatus === 'delivered') {
            $conn->query("UPDATE eadmin SET quantity = quantity - $qty, sales_quantity = sales_quantity + $qty WHERE product_id = $product_id");
         } elseif ($oldStatus === 'delivered' && $newStatus === 'rejected') {
            $conn->query("UPDATE eadmin SET quantity = quantity + $qty, sales_quantity = GREATEST(sales_quantity - $qty, 0) WHERE product_id = $product_id");
         }
      }


      $stmt = $conn->prepare("
            SELECT 
                COUNT(*) AS total_items,
                SUM(price * quantity) AS total_price,
                SUM(discount_price) AS total_discount
            FROM euser_order
            WHERE order_id=? AND status != 'rejected'
        ");
      $stmt->bind_param("i", $order_id);
      $stmt->execute();
      $summary = $stmt->get_result()->fetch_assoc();
      $stmt->close();

      $total_items = $summary['total_items'] ?? 0;
      $total_price = $summary['total_price'] ?? 0;
      $total_discount = $summary['total_discount'] ?? 0;

      // Fetch coupon
      $stmt = $conn->prepare("SELECT coupon_id FROM eorder_summary WHERE order_id=?");
      $stmt->bind_param("i", $order_id);
      $stmt->execute();
      $coupon_id = $stmt->get_result()->fetch_assoc()['coupon_id'] ?? 0;
      $stmt->close();

      $coupon_amount = 0;
      $final_price = $total_price - $total_discount;

      if ($coupon_id > 0) {
         $stmt = $conn->prepare("SELECT discount_type, discount_value, min_order_amount FROM ecoupons WHERE id=? AND status='active'");
         $stmt->bind_param("i", $coupon_id);
         $stmt->execute();
         $coupon = $stmt->get_result()->fetch_assoc();
         $stmt->close();

         if ($coupon && $final_price >= $coupon['min_order_amount']) {
            if ($coupon['discount_type'] === 'percentage') {
               $coupon_amount = ($final_price * $coupon['discount_value']) / 100;
            } else {
               $coupon_amount = $coupon['discount_value'];
            }
            $final_price -= $coupon_amount;
         }
      }


      $stmt = $conn->prepare("
            UPDATE eorder_summary
            SET total_items=?,
                total_price=?,
                total_discount=?,
                coupon_amount=?,
                final_price=?,
                price_status=?
            WHERE order_id=?
        ");
      $stmt->bind_param(
         "idddssi",
         $total_items,
         $total_price,
         $total_discount,
         $coupon_amount,
         $final_price,
         $payment_status,
         $order_id
      );

      if (!$stmt->execute())
         throw new Exception("Order update failed");
      $stmt->close();

      $conn->commit();

      echo json_encode([
         "success" => true,
         "message" => "Order updated successfully"
      ]);

   } catch (Exception $e) {
      $conn->rollback();
      echo json_encode([
         "success" => false,
         "message" => $e->getMessage()
      ]);
   }

   exit;
}


if (isset($_POST['ajax']) && $_POST['ajax'] === 'delete') {

   $order_id = $_POST['order_id'] ?? 0;

   $stmt1 = $conn->prepare('DELETE FROM eadmin_order WHERE id = ?');
   $stmt1->bind_param('i', $order_id);

   $stmt2 = $conn->prepare('DELETE FROM eorder_summary WHERE order_id = ?');
   $stmt2->bind_param('i', $order_id);

   $stmt3 = $conn->prepare('DELETE FROM euser_order WHERE order_id = ?');
   $stmt3->bind_param('i', $order_id);

   $success = $stmt1->execute() && $stmt2->execute() && $stmt3->execute();


   echo json_encode([
      'success' => $success,
      'message' => $success ? 'Order deleted successfully!' : 'Order not deleted.'
   ]);

   $stmt1->close();
   $stmt2->close();
   $stmt3->close();

   exit;
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <title>Orders Details</title>
   <link rel="stylesheet" href="eordera.css">
   <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
   <style>

   </style>
</head>

<body>
   <?php include("nav.php"); ?>

   <div id="filter">
      <?php
      $order_status = $_GET['order_status'] ?? '';
      $payment_status = $_GET['payment_status'] ?? '';
      $soi = $_GET['soi'] ?? '';
      ?>

      <label>Order Status</label>
      <select id="order_status" name="order_status">
         <option value="">--Select--</option>
         <option value="pending" <?= $order_status === 'pending' ? 'selected' : '' ?>>Pending</option>
         <option value="delivered" <?= $order_status === 'delivered' ? 'selected' : '' ?>>Delivered</option>
         <option value="rejected" <?= $order_status === 'rejected' ? 'selected' : '' ?>>Rejected</option>
      </select>

      <label>Payment Status</label>
      <select id="payment_status" name="payment_status">
         <option value="">--Select--</option>
         <option value="Pending" <?= $payment_status === 'Pending' ? 'selected' : '' ?>>Pending</option>
         <option value="Paid" <?= $payment_status === 'Paid' ? 'selected' : '' ?>>Paid</option>
      </select>

      <label>Search Order Id</label>
      <input type="text" id="soi" name="soi" value="<?= htmlspecialchars($soi) ?>">

      <input type="button" id="reset" value="Reset">
   </div>



   <div id="list"></div>


   <div class="modal" id="editModal" tabindex="-1" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; 
        background: rgba(0,0,0,0.5); justify-content:center; align-items:center;">
      <div class="modal-content"
         style="background:#fff; padding:20px; border-radius:8px; width:1300px; position:relative;">
         <h3>Edit Order #<span id="modalOrderId"></span></h3>
         <table id="orderItemsTable">
            <thead>
               <tr>
                  <th>Product ID</th>
                  <th>Product Name</th>
                  <th>Image</th>
                  <th>Quantity</th>
                  <th>Status</th>
               </tr>
            </thead>
            <tbody></tbody>
         </table>
         <Hr>
         <label style="   text-align: center; margin-top: 15px;">Payment status</label>
         <select id="paymentStatus" style="   text-align: center">
            <option value="">--Select--</option>
            <option value="Pending">Pending</option>
            <option value="Paid">Paid</option>
         </select>
         <br><br>
         <button id="saveChanges">Save</button>
         <button id="closeModal">Cancel</button>
      </div>
   </div>
   <script>
      $(document).ready(function () {

         const urlParams = new URLSearchParams(window.location.search);
         let currentPage = urlParams.get('page') ? parseInt(urlParams.get('page')) : 1;

         const params = new URLSearchParams(window.location.search);
         if (params.get('order_filter')) $("#order_status").val(params.get('order_filter'));
         if (params.get('payment_filter')) $("#payment_status").val(params.get('payment_filter'));
         if (params.get('soi')) $("#soi").val(params.get('soi'));

         $("#order_status, #payment_status, #soi").on("change keyup", function () {
            currentPage = 1;
            loadOrders();
         });

         loadOrders();

         function loadOrders() {
            let order_filter = $("#order_status").val();
            let payment_filter = $("#payment_status").val();
            let soi = $("#soi").val();

            $.ajax({
               type: "GET",
               url: "",
               data: {
                  ajax: "getorders",
                  order_filter: order_filter,
                  payment_filter: payment_filter,
                  soi: soi,
                  page: currentPage
               },
               dataType: "json",
               success: function (response) {
                  let orders = response.orders;
                  let total_pages = response.total_pages;

                  let table = `<table>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer ID</th>
                        <th style="text-align: center;">Products</th>
                        <th>Order Date</th>
                        <th>Order Status</th>
                        <th>Amount</th>
                        <th>Payment Status</th>
                        <th>Option</th>
                    </tr>`;

                  Object.keys(orders).sort((a, b) => b - a).forEach(order_id => {
                     let order = orders[order_id];
                     table += `<tr>
                            <td>${order_id}</td>
                            <td>${order.user_id}</td>
                            <td>${order.product_names.join(', ')}</td>
                            <td>${order.order_date.split(' ')[0]}</td>
                            <td><span class="status ${order.status}">${order.status.charAt(0).toUpperCase() + order.status.slice(1)}</span></td>
                            <td>${order.final_price}</td>
                            <td><span class="payment ${order.price_status}">${order.price_status}</span></td>
                            <td>                            
                                <a href="eorderb.php?order_id=${order_id}&order_filter=${order_filter}&payment_filter=${payment_filter}&soi=${soi}&page=${currentPage}" class="view-btn"><i class="bi bi-eye-fill"></i></a>
                                <button value="${order_id}" class="edit-btn"><i class="bi bi-pencil-fill"></i></button>  
                                <button value="${order_id}" class="delete-btn"><i class="bi bi-trash3-fill"></i></button> 
                            </td>
                        </tr>`;
                  });

                  table += `</table>`;


                  $("#list").html(table);

                  let pagination = '<div id="pagination" style="margin-top:10px;">';

                  if (currentPage > 1) {
                     pagination += `<button class="page-btn" data-page="${currentPage - 1}">Prev</button>`;
                  }

                  for (let i = 1; i <= total_pages; i++) {
                     pagination += `<button class="page-btn" ${i === currentPage ? 'disabled' : ''} data-page="${i}">${i}</button>`;
                  }
                  if (total_pages > currentPage) {
                     pagination += `<button class="page-btn" data-page="${currentPage + 1}">Next</button>`;
                  }
                  pagination += '</div>';
                  $("#list").append(pagination);
               },
               error: function () {
                  $("#list").html("Failed to load orders.");
               }
            });
         }

         // Pagination click
         $("#list").on("click", ".page-btn", function () {
            currentPage = parseInt($(this).data("page"));
            loadOrders();
         });

         // Edit button click
         $("#list").on("click", ".edit-btn", function () {
            let order_id = $(this).val();
            $("#modalOrderId").text(order_id);
            $("#editModal").fadeIn();

            $.ajax({
               type: "GET",
               url: "",
               data: { ajax: "status", order_id: order_id },
               dataType: "json",
               success: function (res) {
                  $("#orderItemsTable tbody").html("");
                  res.status.forEach(item => {
                     $("#orderItemsTable tbody").append(`
                        <tr>
                           <td>
                              <input type="hidden" value="${item.id}" class="row-id">
                                 ${item.product_id}
                           </td>
                           <td>${item.product_name}</td>
                           <td>
                              <img src="${item.product_image}" width="60" height="60">
                           </td>
                           <td>${item.quantity}</td>
                           <td>
                              <select class="item-status"
                                 data-old="${item.status}"
                                 style="text-align: center">
                                 <option value="">--Select--</option>
                                 <option value="pending" ${item.status === 'pending' ? 'selected' : ''}>Pending</option>
                                 <option value="delivered" ${item.status === 'delivered' ? 'selected' : ''}>Delivered</option>
                                 <option value="rejected" ${item.status === 'rejected' ? 'selected' : ''}>Reject</option>
                              </select>
                           </td>
                        </tr>
`);

                  })
                  $("#paymentStatus").val(res.payment_status);
               }
            });
         });

         $(document).on("change", ".item-status", function () {
            let newStatus = $(this).val();
            let oldStatus = $(this).data("old");

            if (newStatus === "rejected") {
               if (!confirm("Are you sure you want to reject this item?")) {

                  $(this).val(oldStatus);
                  return;
               }
            }


            $(this).data("old", newStatus);
         });


         $("#closeModal").click(function () {
            $("#editModal").fadeOut();
         });

         $("#saveChanges").click(function () {
            let order_id = $("#modalOrderId").text();
            let newPayment = $("#paymentStatus").val();

            let items = [];
            $("#orderItemsTable tbody tr").each(function () {
               let id = $(this).find(".row-id").val();
               let status = $(this).find(".item-status").val();


               if (status !== "") {
                  items.push({
                     id: id,
                     status: status
                  })
               }

            })

            $.ajax({
               type: "POST",
               url: "",
               data: { ajax: "editsub", order_id: order_id, items: JSON.stringify(items), payment_status: newPayment },
               success: function (res) {
                  if (res.success) {
                     alert(res.message);
                     $("#editModal").fadeOut();
                     loadOrders();
                  }
               },
               error: function () { alert("Failed to save changes."); }
            });
         });

         // Delete button click
         $("#list").on("click", ".delete-btn", function () {
            let order_id = $(this).val();
            if (!confirm("Are you sure you want to delete this order?")) return;

            $.ajax({
               type: "POST",
               url: "",
               data: { ajax: "delete", order_id: order_id },
               dataType: "json",
               success: function (response) {
                  alert(response.message);
                  if (response.success) loadOrders();
               },
               error: function () { alert("Failed to delete order."); }
            });
         });
         $("#reset").click(function () {
            $("#order_status").val("");
            $("#payment_status").val("");
            $("#soi").val("");
            currentPage = 1;

            window.history.replaceState({}, document.title, window.location.pathname);
            loadOrders();
         });

      });
   </script>
</body>

</html>