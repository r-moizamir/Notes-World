<?php include 'logic.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/style.css?v=17">
</head>
<body class="dashboard-body">

<nav class="navbar-custom d-flex justify-content-between align-items-center mb-5">
    <div class="navbar-brand-custom"><i class="fas fa-globe-americas me-2"></i> Notes World</div>
    <div>
        <button class="btn btn-outline-light me-2 rounded-pill" data-bs-toggle="modal" data-bs-target="#adminProfileModal"><i class="fas fa-user-cog me-1"></i> Edit Profile</button>
        <a href="index.php" class="btn-logout"><i class="fas fa-sign-out-alt me-1"></i> Logout</a>
    </div>
</nav>

<div class="container">
    <?php if(isset($_GET['success'])): ?>
        <?php if($_GET['success'] == 'contact_updated'): ?><div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle me-2"></i> Contact Details Updated Successfully!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php elseif($_GET['success'] == 'about_updated'): ?><div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle me-2"></i> About Us Updated Successfully!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php else: ?><div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle me-2"></i> Action Successful!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
    <?php endif; ?>

    <ul class="nav nav-pills nav-pills-custom" id="adminTabs" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#add-student"><i class="fas fa-user-plus me-1"></i> Add Student</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#search-student"><i class="fas fa-search me-1"></i> Search Student</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#upload-docs"><i class="fas fa-cloud-upload-alt me-1"></i> Upload Documents</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#view-feedback"><i class="fas fa-comments me-1"></i> Feedbacks</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#contact-us"><i class="fas fa-address-book me-1"></i> Contact Us</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#about-us"><i class="fas fa-info-circle me-1"></i> About Us</button></li> </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="add-student">
            <div class="dashboard-card">
                <h3 class="card-title-custom"><i class="fas fa-user-plus me-2 text-primary"></i> Add New Student</h3>
                <form method="POST" class="row g-3">
                    <div class="col-md-3"><label class="form-label-custom">MIS ID</label><input type="text" name="mis_id" class="form-control form-control-custom" required></div>
                    <div class="col-md-3"><label class="form-label-custom">Name</label><input type="text" name="name" class="form-control form-control-custom" required></div>
                    <div class="col-md-3"><label class="form-label-custom">Department</label><input type="text" name="dept" class="form-control form-control-custom" required></div>
                    <div class="col-md-3"><label class="form-label-custom">Semester</label><input type="text" name="sem" class="form-control form-control-custom" required></div>
                    <div class="col-md-3"><label class="form-label-custom">Section</label><input type="text" name="sec" class="form-control form-control-custom" required></div>
                    <div class="col-md-4"><label class="form-label-custom">Email</label><input type="email" name="email" class="form-control form-control-custom" required></div>
                    <div class="col-md-3"><label class="form-label-custom">Password</label><input type="password" name="password" class="form-control form-control-custom" required></div>
                    <div class="col-md-2 d-flex align-items-end"><button type="submit" name="add_student" class="btn btn-gradient w-100">Save</button></div>
                </form>
            </div>
        </div>

        <div class="tab-pane fade" id="search-student">
            <div class="dashboard-card mb-4" style="background: #eef2f7; border-left: 5px solid #001a4d;">
                <h4 class="card-title-custom mb-3">Search Student</h4>
                <div class="row g-2 align-items-center">
                    <div class="col-12"><input type="text" id="liveSearchInput" class="form-control form-control-custom" placeholder="Start typing Name, MIS ID, or Dept to search..." style="background: white;"></div>
                </div>
            </div>
            <div class="dashboard-card">
                <h3 class="card-title-custom mb-3">Student Records</h3>
                <div class="table-responsive">
                    <table class="table table-hover table-custom mb-0">
                        <thead><tr><th>MIS ID</th><th>Name</th><th>Dept</th><th>Sem</th><th>Sec</th><th>Email</th><th style="width:180px;">Password</th><th class="text-center">Action</th></tr></thead>
                        <tbody id="studentTableBody">
                            <?php if ($students_result && $students_result->num_rows > 0): ?>
                                <?php while($row = $students_result->fetch_assoc()): ?>
                                    <tr>
                                        <td><strong><?php echo $row['mis_id']; ?></strong></td>
                                        <td><?php echo $row['name']; ?></td>
                                        <td><?php echo $row['department']; ?></td>
                                        <td><span class="badge bg-secondary"><?php echo $row['semester']; ?></span></td>
                                        <td><?php echo $row['section']; ?></td>
                                        <td><?php echo $row['email']; ?></td>
                                        <td><div class="input-group input-group-sm"><input type="password" value="<?php echo $row['password']; ?>" class="form-control border-0 bg-transparent" id="passInput_<?php echo $row['id']; ?>" readonly><button class="btn btn-sm btn-outline-secondary border-0" type="button" onclick="toggleTablePass(<?php echo $row['id']; ?>)"><i class="fas fa-eye" id="passIcon_<?php echo $row['id']; ?>"></i></button></div></td>
                                        <td class="text-center"><button class="btn btn-sm btn-warning text-white me-1" onclick="openEditModal('<?php echo $row['id']; ?>','<?php echo $row['mis_id']; ?>','<?php echo $row['name']; ?>','<?php echo $row['department']; ?>','<?php echo $row['semester']; ?>','<?php echo $row['section']; ?>','<?php echo $row['email']; ?>','<?php echo $row['password']; ?>')"><i class="fas fa-edit"></i></button><a href="logic.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?');"><i class="fas fa-trash"></i></a></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?><tr><td colspan="8" class="text-center py-4 text-muted">No students found.</td></tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="upload-docs">
            <div class="dashboard-card mb-4">
                <h3 class="card-title-custom"><i class="fas fa-file-upload me-2 text-primary"></i> Upload Documents</h3>
                <form method="POST" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-md-4"><label class="form-label-custom">Select Department(s)</label><div class="checkbox-list"><label><input type="checkbox" name="target_dept[]" value="All Departments"> <b>All Departments</b></label><?php $all_depts->data_seek(0); while($d = $all_depts->fetch_assoc()): ?><label><input type="checkbox" name="target_dept[]" value="<?php echo $d['department']; ?>"> <?php echo $d['department']; ?></label><?php endwhile; ?></div></div>
                        <div class="col-md-4"><label class="form-label-custom">Select Semester(s)</label><div class="checkbox-list"><label><input type="checkbox" name="target_sem[]" value="All Semesters"> <b>All Semesters</b></label><?php $all_sems->data_seek(0); while($s = $all_sems->fetch_assoc()): ?><label><input type="checkbox" name="target_sem[]" value="<?php echo $s['semester']; ?>"> Semester <?php echo $s['semester']; ?></label><?php endwhile; ?></div></div>
                        <div class="col-md-4"><label class="form-label-custom">Select Student(s)</label><div class="checkbox-list"><label><input type="checkbox" name="target_student[]" value="All Students"> <b>All Students</b></label><?php $all_students_list->data_seek(0); while($st = $all_students_list->fetch_assoc()): ?><label><input type="checkbox" name="target_student[]" value="<?php echo $st['email']; ?>"> <?php echo $st['name']; ?></label><?php endwhile; ?></div></div>
                        <div class="col-12 mt-3"><label class="form-label-custom">Select File</label><input class="form-control form-control-custom" type="file" name="file" required></div>
                        <div class="col-12 mt-3"><button type="submit" name="upload_doc" class="btn btn-gradient w-100 py-2">Send Document</button></div>
                    </div>
                </form>
            </div>
            <div class="dashboard-card">
                <h4 class="card-title-custom"><i class="fas fa-history me-2 text-secondary"></i> Past Sended Files</h4>
                <div class="table-responsive">
                    <table class="table table-bordered table-custom mb-0">
                        <thead><tr><th>File Name</th><th>Target Dept</th><th>Target Sem</th><th>Target Student</th><th>Date</th><th class="text-center">Action</th></tr></thead>
                        <tbody>
                            <?php if ($documents_result && $documents_result->num_rows > 0): ?>
                                <?php while($doc = $documents_result->fetch_assoc()): ?>
                                    <tr><td><?php echo $doc['file_name']; ?></td><td><?php echo $doc['target_dept']; ?></td><td><?php echo $doc['target_sem']; ?></td><td><?php echo (strlen($doc['target_student']) > 30) ? substr($doc['target_student'],0,30)."..." : $doc['target_student']; ?></td><td><?php echo $doc['upload_date']; ?></td><td class="text-center"><a href="logic.php?delete_doc=<?php echo $doc['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Permanently delete this file?');"><i class="fas fa-trash"></i></a></td></tr>
                                <?php endwhile; ?>
                            <?php else: ?><tr><td colspan="6" class="text-center text-muted">No documents sent yet.</td></tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="view-feedback">
            <div class="dashboard-card">
                <h3 class="card-title-custom"><i class="fas fa-comments me-2 text-primary"></i> Student Feedbacks</h3>
                <div class="table-responsive">
                    <table class="table table-hover table-custom mb-0">
                        <thead><tr><th>Date</th><th>MIS ID</th><th>Student Name</th><th>Email</th><th>Description</th><th class="text-center">Action</th></tr></thead>
                        <tbody>
                            <?php if ($feedbacks_result && $feedbacks_result->num_rows > 0): ?>
                                <?php while($fb = $feedbacks_result->fetch_assoc()): ?>
                                    <tr>
                                        <td class="text-muted small"><?php echo $fb['submission_date']; ?></td>
                                        <td><strong><?php echo $fb['mis_id']; ?></strong></td>
                                        <td><?php echo $fb['name']; ?></td>
                                        <td><?php echo $fb['email']; ?></td>
                                        <td><?php echo (strlen($fb['description']) > 30) ? substr($fb['description'],0,30)."..." : $fb['description']; ?></td>
                                        <td class="text-center"><button class="btn btn-sm btn-info text-white" onclick="viewFeedback('<?php echo $fb['submission_date']; ?>', '<?php echo $fb['mis_id']; ?>', '<?php echo addslashes($fb['name']); ?>', '<?php echo $fb['email']; ?>', '<?php echo htmlspecialchars(addslashes($fb['description'])); ?>')"><i class="fas fa-eye"></i></button></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?><tr><td colspan="6" class="text-center py-4 text-muted">No feedback received yet.</td></tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="contact-us">
            <div class="dashboard-card" style="max-width: 700px; margin: 0 auto;">
                <h3 class="card-title-custom text-center"><i class="fas fa-address-book me-2 text-primary"></i> Manage Contact Details</h3>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label-custom">Name</label> <input type="text" name="c_name" class="form-control form-control-custom" value="<?php echo htmlspecialchars($contact_data['name']); ?>">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3"><label class="form-label-custom">Phone Number</label><input type="text" name="c_phone" class="form-control form-control-custom" value="<?php echo htmlspecialchars($contact_data['phone']); ?>"></div>
                        <div class="col-md-6 mb-3"><label class="form-label-custom">Email Address</label><input type="email" name="c_email" class="form-control form-control-custom" value="<?php echo htmlspecialchars($contact_data['email']); ?>"></div>
                    </div>
                    <div class="mb-4"><label class="form-label-custom">Address / Location</label><textarea name="c_addr" class="form-control form-control-custom" rows="3"><?php echo htmlspecialchars($contact_data['address']); ?></textarea></div>
                    <button type="submit" name="save_contact" class="btn btn-gradient w-100">Save Contact Details</button>
                </form>
            </div>
        </div>

        <div class="tab-pane fade" id="about-us">
            <div class="dashboard-card" style="max-width: 700px; margin: 0 auto;">
                <h3 class="card-title-custom text-center"><i class="fas fa-info-circle me-2 text-primary"></i> Manage About Us</h3>
                <form method="POST">
                    <div class="mb-4">
                        <label class="form-label-custom">Description</label>
                        <textarea name="about_desc" class="form-control form-control-custom" rows="8"><?php echo htmlspecialchars($about_data['description']); ?></textarea>
                    </div>
                    <button type="submit" name="save_about" class="btn btn-gradient w-100">Save About Us</button>
                </form>
            </div>
        </div>

    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content"><div class="modal-header bg-primary text-white"><h5 class="modal-title">Edit Student</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div><div class="modal-body"><form method="POST"><input type="hidden" name="edit_id" id="edit_id"><div class="mb-2"><label>MIS ID</label><input type="text" name="edit_mis" id="edit_mis" class="form-control" required></div><div class="mb-2"><label>Name</label><input type="text" name="edit_name" id="edit_name" class="form-control" required></div><div class="mb-2"><label>Department</label><input type="text" name="edit_dept" id="edit_dept" class="form-control" required></div><div class="row"><div class="col-6 mb-2"><label>Semester</label><input type="text" name="edit_sem" id="edit_sem" class="form-control" required></div><div class="col-6 mb-2"><label>Section</label><input type="text" name="edit_sec" id="edit_sec" class="form-control" required></div></div><div class="mb-2"><label>Email</label><input type="email" name="edit_email" id="edit_email" class="form-control" required></div><div class="mb-3"><label>Password</label><input type="text" name="edit_password" id="edit_password" class="form-control" required></div><button type="submit" name="update_student" class="btn btn-primary w-100">Update Student</button></form></div></div></div></div>
<div class="modal fade" id="adminProfileModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content"><div class="modal-header bg-dark text-white"><h5 class="modal-title">Edit Admin Profile</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div><div class="modal-body"><form method="POST"><div class="mb-2"><label class="form-label">MIS ID</label><input type="text" name="admin_mis" class="form-control" value="<?php echo isset($admin_data['mis_id']) ? $admin_data['mis_id'] : ''; ?>" required></div><div class="mb-2"><label class="form-label">Full Name</label><input type="text" name="admin_name" class="form-control" value="<?php echo isset($admin_data['name']) ? $admin_data['name'] : ''; ?>" required></div><div class="mb-2"><label class="form-label">Email</label><input type="email" name="admin_email" class="form-control" value="<?php echo isset($admin_data['email']) ? $admin_data['email'] : ''; ?>" required></div><div class="mb-3"><label class="form-label">Password</label><div class="input-group"><input type="password" name="admin_password" id="admin_pass" class="form-control" value="<?php echo isset($admin_data['password']) ? $admin_data['password'] : ''; ?>" required><button class="btn btn-outline-secondary" type="button" onclick="toggleAdminPass()"><i class="fas fa-eye" id="admin_pass_icon"></i></button></div></div><button type="submit" name="update_admin_profile" class="btn btn-dark w-100">Save Changes</button></form></div></div></div></div>
<div class="modal fade" id="viewFeedbackModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content"><div class="modal-header bg-info text-white"><h5 class="modal-title">Feedback Details</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div><div class="modal-body"><p><strong>Date:</strong> <span id="view_date"></span></p><p><strong>MIS ID:</strong> <span id="view_mis"></span></p><p><strong>Name:</strong> <span id="view_name"></span></p><p><strong>Email:</strong> <span id="view_email"></span></p><hr><p><strong>Description:</strong></p><div class="p-3 bg-light border rounded" id="view_desc" style="white-space: pre-wrap;"></div></div></div></div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/admin.js"></script>
<script>
    function viewFeedback(date, mis, name, email, desc) {
        document.getElementById('view_date').innerText = date;
        document.getElementById('view_mis').innerText = mis;
        document.getElementById('view_name').innerText = name;
        document.getElementById('view_email').innerText = email;
        document.getElementById('view_desc').innerText = desc;
        new bootstrap.Modal(document.getElementById('viewFeedbackModal')).show();
    }
</script>
</body>
</html>