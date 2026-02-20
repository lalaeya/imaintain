<?php
session_start();
?>

<div class="navbar">
    <ul>
        <!-- Admin -->
        <?php if ($_SESSION['role'] == 'Admin'): ?>
            <li><a href="admin/admin_dashboard.php">Dashboard</a></li>
            <li><a href="admin/manage_users.php">Manage Users</a></li>
            <li><a href="admin/manage_complaints.php">Manage Complaints</a></li>
            <li><a href="admin/track_complaints.php">Track Complaints</a></li>
            <li><a href="admin/respond_complaint.php">Respond Complaints</a></li>
            <li><a href="admin/view_complaint_history.php">Complaint History</a></li>
        <?php endif; ?>

        <!-- Support Agent -->
        <?php if ($_SESSION['role'] == 'Support Agent'): ?>
            <li><a href="support_agent/support_agent_dashboard.php">Dashboard</a></li>
            <li><a href="support_agent/track_complaints.php">Track Complaints</a></li>
            <li><a href="support_agent/respond_complaint.php">Respond Complaints</a></li>
            <li><a href="support_agent/submit_complaint.php">Submit Complaint</a></li>
        <?php endif; ?>

        <!-- Customer -->
        <?php if ($_SESSION['role'] == 'Customer'): ?>
            <li><a href="customer/customer_dashboard.php">Dashboard</a></li>
            <li><a href="customer/submit_complaint.php">Submit Complaint</a></li>
            <li><a href="customer/track_complaints.php">Track Complaints</a></li>
        <?php endif; ?>

        <!-- Common Links -->
        <li><a href="update_profile.php">Update Profile</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</div>
