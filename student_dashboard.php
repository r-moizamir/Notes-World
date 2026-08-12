<?php 
include 'logic.php'; 
if (!isset($_SESSION['user']) || $_SESSION['role'] != 'student') { header("Location: index.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/style.css?v=18">
</head>
<body class="dashboard-body">

<nav class="navbar-custom d-flex justify-content-between align-items-center mb-5">
    <div class="navbar-brand-custom"><i class="fas fa-globe-americas me-2"></i> Notes World</div>
    <div class="d-flex align-items-center">
        <button class="btn btn-outline-light me-2 rounded-pill" data-bs-toggle="modal" data-bs-target="#studentProfileModal"><i class="fas fa-user-cog me-1"></i> Edit Profile</button>
        <a href="index.php" class="btn-logout"><i class="fas fa-sign-out-alt me-1"></i> Logout</a>
    </div>
</nav>

<div class="container">
    <?php if(isset($_GET['success'])): ?>
        <?php if($_GET['success'] == 'profile_updated'): ?><div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle me-2"></i> Profile Updated Successfully!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php elseif($_GET['success'] == 'feedback_sent'): ?><div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle me-2"></i> Feedback Sent Successfully!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php elseif($_GET['success'] == 'feedback_updated'): ?><div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle me-2"></i> Feedback Updated Successfully!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>
    <?php endif; ?>

    <ul class="nav nav-pills nav-pills-custom" id="stuTabs" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#documents"><i class="fas fa-book-reader me-1"></i> Study Materials</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#feedback"><i class="fas fa-comment-alt me-1"></i> Feedback</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#contact-us"><i class="fas fa-phone-alt me-1"></i> Contact Us</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#about-us"><i class="fas fa-info-circle me-1"></i> About Us</button></li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="documents">
            <div class="dashboard-card">
                <div class="d-flex justify-content-between align-items-center mb-4"><h3 class="card-title-custom mb-0"><i class="fas fa-file-alt me-2 text-primary"></i> Available Documents</h3></div>
                <div class="table-responsive">
                    <table class="table table-hover table-custom mb-0">
                        <thead><tr><th width="30%">Document Name</th><th>For Department</th><th>For Semester</th><th>Upload Date</th><th class="text-center">Action</th></tr></thead>
                        <tbody>
                            <?php if ($documents_result && $documents_result->num_rows > 0): ?>
                                <?php while($row = $documents_result->fetch_assoc()): ?>
                                    <tr>
                                        <td><div class="d-flex align-items-center"><div class="bg-light rounded p-2 me-3 text-primary"><i class="fas fa-file-alt fa-lg"></i></div><span class="fw-bold text-dark"><?php echo $row['file_name']; ?></span></div></td>
                                        <td><span class="badge bg-light text-dark border"><?php echo $row['target_dept']; ?></span></td>
                                        <td><span class="badge bg-light text-dark border"><?php echo $row['target_sem']; ?></span></td>
                                        <td class="text-muted small"><i class="far fa-calendar-alt me-1"></i> <?php echo date("M d, Y", strtotime($row['upload_date'])); ?></td>
                                        <td class="text-center"><a href="<?php echo $row['file_path']; ?>" class="btn btn-sm btn-gradient text-white px-3" download><i class="fas fa-download me-1"></i> Download</a></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?><tr><td colspan="5" class="text-center py-5 text-muted"><i class="fas fa-folder-open fa-3x mb-3 text-secondary opacity-50"></i><br>No documents have been uploaded yet.</td></tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="feedback">
            <div class="dashboard-card mb-4">
                <h3 class="card-title-custom"><i class="fas fa-paper-plane me-2 text-primary"></i> Send Feedback</h3>
                <form method="POST" class="row g-3">
                    <div class="col-md-4"><label class="form-label-custom">MIS ID</label><input type="text" name="f_mis" class="form-control form-control-custom" value="<?php echo isset($student_data['mis_id']) ? $student_data['mis_id'] : ''; ?>" required></div>
                    <div class="col-md-4"><label class="form-label-custom">Name</label><input type="text" name="f_name" class="form-control form-control-custom" value="<?php echo isset($student_data['name']) ? $student_data['name'] : ''; ?>" required></div>
                    <div class="col-md-4"><label class="form-label-custom">Email</label><input type="email" name="f_email" class="form-control form-control-custom" value="<?php echo isset($student_data['email']) ? $student_data['email'] : ''; ?>" required></div>
                    <div class="col-12"><label class="form-label-custom">Description</label><textarea name="f_desc" class="form-control form-control-custom" rows="3" placeholder="Write your feedback here..." required></textarea></div>
                    <div class="col-12 text-end"><button type="submit" name="submit_feedback" class="btn btn-gradient px-5">Submit Feedback</button></div>
                </form>
            </div>

            <div class="dashboard-card">
                <h4 class="card-title-custom"><i class="fas fa-history me-2 text-secondary"></i> My Feedback History</h4>
                <div class="table-responsive">
                    <table class="table table-hover table-custom mb-0">
                        <thead><tr><th>Date</th><th>Description</th><th class="text-center">Action</th></tr></thead>
                        <tbody>
                            <?php if ($student_feedbacks && $student_feedbacks->num_rows > 0): ?>
                                <?php while($fb = $student_feedbacks->fetch_assoc()): ?>
                                    <tr>
                                        <td style="width: 20%;" class="text-muted small"><?php echo $fb['submission_date']; ?></td>
                                        <td><?php echo (strlen($fb['description']) > 50) ? substr($fb['description'],0,50)."..." : $fb['description']; ?></td>
                                        <td class="text-center" style="width: 20%;">
                                            <button class="btn btn-sm btn-info text-white me-1" onclick="viewFeedback('<?php echo $fb['submission_date']; ?>', '<?php echo htmlspecialchars(addslashes($fb['description'])); ?>')"><i class="fas fa-eye"></i></button>
                                            <button class="btn btn-sm btn-warning text-white me-1" onclick="openFeedbackEdit('<?php echo $fb['id']; ?>', '<?php echo htmlspecialchars(addslashes($fb['description'])); ?>')"><i class="fas fa-edit"></i></button>
                                            <a href="logic.php?delete_feedback=<?php echo $fb['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this feedback?');"><i class="fas fa-trash"></i></a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?><tr><td colspan="3" class="text-center py-4 text-muted">You haven't sent any feedback yet.</td></tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="contact-us">
            <div class="dashboard-card" style="max-width: 700px; margin: 0 auto;">
                <h3 class="card-title-custom text-center mb-4"><i class="fas fa-headset me-2 text-primary"></i> Contact Information</h3>
                <div class="p-4 rounded border bg-light">
                    <?php if($contact_data['name']): ?><div class="mb-3 d-flex align-items-center"><i class="fas fa-building fa-2x text-secondary me-3" style="width: 40px; text-align: center;"></i><div><small class="text-muted text-uppercase fw-bold">Name</small><h5 class="mb-0 text-dark"><?php echo htmlspecialchars($contact_data['name']); ?></h5></div></div><hr><?php endif; ?>
                    <?php if($contact_data['phone']): ?><div class="mb-3 d-flex align-items-center"><i class="fas fa-phone fa-2x text-success me-3" style="width: 40px; text-align: center;"></i><div><small class="text-muted text-uppercase fw-bold">Phone Number</small><h5 class="mb-0 text-dark"><?php echo htmlspecialchars($contact_data['phone']); ?></h5></div></div><hr><?php endif; ?>
                    <?php if($contact_data['email']): ?><div class="mb-3 d-flex align-items-center"><i class="fas fa-envelope fa-2x text-primary me-3" style="width: 40px; text-align: center;"></i><div><small class="text-muted text-uppercase fw-bold">Email Address</small><h5 class="mb-0 text-dark"><?php echo htmlspecialchars($contact_data['email']); ?></h5></div></div><hr><?php endif; ?>
                    <?php if($contact_data['address']): ?><div class="d-flex align-items-center"><i class="fas fa-map-marker-alt fa-2x text-danger me-3" style="width: 40px; text-align: center;"></i><div><small class="text-muted text-uppercase fw-bold">Address</small><h5 class="mb-0 text-dark" style="white-space: pre-wrap;"><?php echo htmlspecialchars($contact_data['address']); ?></h5></div></div><?php endif; ?>
                    <?php if(!$contact_data['name'] && !$contact_data['phone'] && !$contact_data['email'] && !$contact_data['address']): ?><div class="text-center text-muted py-3">No contact information available at the moment.</div><?php endif; ?>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="about-us">
            <div class="dashboard-card" style="max-width: 700px; margin: 0 auto;">
                <h3 class="card-title-custom text-center mb-4"><i class="fas fa-info-circle me-2 text-primary"></i> About Us</h3>
                <div class="p-4 rounded border bg-light">
                    <?php if($about_data['description']): ?>
                        <div style="white-space: pre-wrap; font-size: 16px; color: #333; line-height: 1.6;"><?php echo htmlspecialchars($about_data['description']); ?></div>
                    <?php else: ?>
                        <div class="text-center text-muted py-3">No information available yet.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</div>

<div class="modal fade" id="studentProfileModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content"><div class="modal-header bg-dark text-white"><h5 class="modal-title">Edit My Profile</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div><div class="modal-body"><form method="POST"><input type="hidden" name="stu_id" value="<?php echo $student_data['id']; ?>"><div class="mb-2"><label class="form-label">MIS ID</label><input type="text" class="form-control bg-light" value="<?php echo isset($student_data['mis_id']) ? $student_data['mis_id'] : ''; ?>" readonly></div><div class="mb-2"><label class="form-label">Full Name</label><input type="text" name="stu_name" class="form-control" value="<?php echo isset($student_data['name']) ? $student_data['name'] : ''; ?>" required></div><div class="mb-2"><label class="form-label">Email</label><input type="email" name="stu_email" class="form-control" value="<?php echo isset($student_data['email']) ? $student_data['email'] : ''; ?>" required></div><div class="mb-3"><label class="form-label">Password</label><div class="input-group"><input type="password" name="stu_password" id="stu_pass" class="form-control" value="<?php echo isset($student_data['password']) ? $student_data['password'] : ''; ?>" required><button class="btn btn-outline-secondary" type="button" onclick="toggleStuPass()"><i class="fas fa-eye" id="stu_pass_icon"></i></button></div></div><button type="submit" name="update_self_student" class="btn btn-dark w-100">Save Changes</button></form></div></div></div></div>
<div class="modal fade" id="editFeedbackModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content"><div class="modal-header bg-warning text-white"><h5 class="modal-title">Edit Feedback</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div><div class="modal-body"><form method="POST"><input type="hidden" name="edit_f_id" id="edit_f_id"><div class="mb-3"><label class="form-label">Description</label><textarea name="edit_f_desc" id="edit_f_desc" class="form-control" rows="5" required></textarea></div><button type="submit" name="update_feedback" class="btn btn-warning text-white w-100">Update Feedback</button></form></div></div></div></div>
<div class="modal fade" id="viewFeedbackModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content"><div class="modal-header bg-info text-white"><h5 class="modal-title">My Feedback Details</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div><div class="modal-body"><p><strong>Date:</strong> <span id="view_date"></span></p><hr><p><strong>Description:</strong></p><div class="p-3 bg-light border rounded" id="view_desc" style="white-space: pre-wrap;"></div></div></div></div></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/student.js"></script>
<script>
    function openFeedbackEdit(id, desc) {
        document.getElementById('edit_f_id').value = id;
        document.getElementById('edit_f_desc').value = desc;
        new bootstrap.Modal(document.getElementById('editFeedbackModal')).show();
    }
    function viewFeedback(date, desc) {
        document.getElementById('view_date').innerText = date;
        document.getElementById('view_desc').innerText = desc;
        new bootstrap.Modal(document.getElementById('viewFeedbackModal')).show();
    }
</script>
</body>
</html>