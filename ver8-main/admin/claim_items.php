<?php
require('../config/connection.php');

session_start();

// Redirect if user is not logged in or not an admin
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header("location: ../login.php");
    exit();
}

$current_user_id = $_SESSION['id'];

// Fetch all claims from the database
$sql = "SELECT * FROM claims";
$stmt = $connection->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/sidebar.css">
    <title>Admin - Claims</title>
    
</head>
<body>

<button class="burger-menu" aria-label="Toggle Sidebar">
    <i class="fas fa-bars"></i>
</button>

<div class="overlay"></div>

<nav class="sidebar">
    <h2><?php echo ucfirst($_SESSION['user_type']); ?></h2>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="dashboard.php" class="nav-link">
                <i class="nav-icon fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="nav-item has-treeview">
            <a href="#" class="nav-link">
                <i class="nav-icon fas fa-users-cog"></i>
                <span>User Management</span>
                <i class="right fas fa-angle-left"></i>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item">
                    <a href="administrator.php" class="nav-link">
                        <i class="fas fa-circle nav-icon text-red"></i>
                        <span>Administrator</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="allOfficial.php" class="nav-link">
                        <i class="fas fa-circle nav-icon text-red"></i>
                        <span>Student</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="officialEndTerm.php" class="nav-link">
                        <i class="fas fa-circle nav-icon text-red"></i>
                        <span>Staff</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="officialEndTerm.php" class="nav-link">
                        <i class="fas fa-circle nav-icon text-red"></i>
                        <span>Workers</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="officialEndTerm.php" class="nav-link">
                        <i class="fas fa-circle nav-icon text-red"></i>
                        <span>Block</span>
                    </a>
                </li>
            </ul>
        </li>
        <li class="nav-item">
            <a href="found_items.php" class="nav-link">
                <i class="nav-icon fas fa-history"></i>
                <span>Found Items</span>
            </a>
        </li>
           <li class="nav-item">
            <a href="claim_items.php" class="nav-link page-active">
                <i class="nav-icon fas fa-history"></i>
                <span>Claim</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="systemLogs.php" class="nav-link">
                <i class="nav-icon fas fa-history"></i>
                <span>System Logs</span>
            </a>
        </li>
    </ul>
</nav>

<div class="content">
    <div class="card">
        <h1>Claims</h1>
    </div>
    
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Student/Staff ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Last Seen</th>
                <th>Date Lost</th>
                <th>Claim Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row["student_staff_id"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["name"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["description"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["last_seen"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["date_lost"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["claim_date"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["status"]) . "</td>";
                    echo "<td>";
                    // Button to trigger the message modal
                    echo "<button class='btn btn-info btn-sm message-user-btn' 
                                data-bs-toggle='modal' 
                                data-bs-target='#messageModal' 
                                data-recipient-id='" . htmlspecialchars($row["student_staff_id"]) . "' 
                                data-recipient-name='" . htmlspecialchars($row["name"]) . "'>Message User</button>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='8' class='text-center'>No claims found.</td></tr>";
            }
            $stmt->close();
            // Close connection only after all queries are done
            // $connection->close(); // Keep connection open if needed for other parts of the page or subsequent includes
            ?>
        </tbody>
    </table>
</div>

<div class="modal fade" id="messageModal" tabindex="-1" aria-labelledby="messageModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="message.php" method="POST">
        <div class="modal-header">
          <h5 class="modal-title" id="messageModalLabel">Message <span id="modalRecipientName"></span></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="recipient_id" id="recipientIdInput">
          <div class="mb-3">
            <label for="messageText" class="form-label">Message:</label>
            <textarea class="form-control" id="messageText" name="message_content" rows="5" required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Send Message</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>

<script>
    // Sidebar Toggle
    const burgerMenu = document.querySelector('.burger-menu');
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.querySelector('.overlay');

    burgerMenu.addEventListener('click', () => {
        sidebar.classList.toggle('active');
        overlay.classList.toggle('active');
        burgerMenu.querySelector('i').classList.toggle('fa-bars');
        burgerMenu.querySelector('i').classList.toggle('fa-times');
    });

    overlay.addEventListener('click', () => {
        sidebar.classList.remove('active');
        overlay.classList.remove('active');
        burgerMenu.querySelector('i').classList.add('fa-bars');
        burgerMenu.querySelector('i').classList.remove('fa-times');
    });

    // Dropdown Toggle
    document.querySelectorAll('.nav-item.has-treeview > .nav-link').forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const parent = this.parentNode;
            
            // Close other open sub-menus
            document.querySelectorAll('.nav-item.has-treeview.open').forEach(openParent => {
                if (openParent !== parent) {
                    openParent.classList.remove('open');
                    const openIcon = openParent.querySelector('.right');
                    if (openIcon) {
                        openIcon.classList.remove('fa-angle-down');
                        openIcon.classList.add('fa-angle-left');
                    }
                }
            });

            parent.classList.toggle('open');
            
            const icon = this.querySelector('.right');
            if (icon) {
                icon.classList.toggle('fa-angle-left');
                icon.classList.toggle('fa-angle-down');
            }
        });
    });

    // Populate Message Modal with recipient ID and Name
    const messageModal = document.getElementById('messageModal');
    messageModal.addEventListener('show.bs.modal', function (event) {
        // Button that triggered the modal
        const button = event.relatedTarget; 
        // Extract info from data-bs-* attributes
        const recipientId = button.getAttribute('data-recipient-id');
        const recipientName = button.getAttribute('data-recipient-name');

        // Update the modal's content.
        const modalRecipientName = messageModal.querySelector('#modalRecipientName');
        const recipientIdInput = messageModal.querySelector('#recipientIdInput');
        
        modalRecipientName.textContent = recipientName;
        recipientIdInput.value = recipientId;
    });

    
</script>

</body>
</html>