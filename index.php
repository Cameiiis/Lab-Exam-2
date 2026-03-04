<?php 
include('db_conn.php'); 

if (isset($_POST['enroll'])) {
    $fn = $_POST['firstname']; $ln = $_POST['lastname']; $em = $_POST['email'];
    $cn = $_POST['course']; $dt = $_POST['date'];
    $q1 = "INSERT INTO student (FirstName, LastName, Email) VALUES ('$fn', '$ln', '$em')";
    if (mysqli_query($conn, $q1)) {
        $sid = mysqli_insert_id($conn);
        mysqli_query($conn, "INSERT INTO enrollment (StudentID, CourseName, EnrollmentDate) VALUES ('$sid', '$cn', '$dt')");
    }
    header("Location: index.php");
}

if (isset($_POST['update'])) {
    $id = $_POST['sid']; $fn = $_POST['firstname']; $ln = $_POST['lastname'];
    $em = $_POST['email']; $cn = $_POST['course']; $dt = $_POST['date'];
    mysqli_query($conn, "UPDATE student SET FirstName='$fn', LastName='$ln', Email='$em' WHERE StudentId=$id");
    mysqli_query($conn, "UPDATE enrollment SET CourseName='$cn', EnrollmentDate='$dt' WHERE StudentID=$id");
    header("Location: index.php");
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM enrollment WHERE StudentID = $id");
    mysqli_query($conn, "DELETE FROM student WHERE StudentId = $id");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Enrollment Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --main-color: #083F45; }
        body { background-color: #f0f2f2; font-family: 'Segoe UI', sans-serif; }
        .sidebar { background-color: var(--main-color); color: white; min-height: 100vh; padding: 30px; }
        .btn-custom { background-color: var(--main-color); color: white; border: none; }
        .student-card { border-left: 5px solid var(--main-color); background: white; transition: 0.3s; }
        .badge-course { background-color: #e8f4f5; color: var(--main-color); border: 1px solid var(--main-color); }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 sidebar shadow">
            <h3 class="mb-4">Registration</h3>
            <form method="POST">
                <div class="mb-3">
                    <label class="small">First Name</label>
                    <input type="text" name="firstname" class="form-control form-control-sm" required>
                </div>
                <div class="mb-3">
                    <label class="small">Last Name</label>
                    <input type="text" name="lastname" class="form-control form-control-sm" required>
                </div>
                <div class="mb-3">
                    <label class="small">Email Address</label>
                    <input type="email" name="email" class="form-control form-control-sm" required>
                </div>
                <div class="mb-3">
                    <label class="small">Select Course</label>
                    <input type="text" name="course" class="form-control form-control-sm" placeholder="e.g. BSCS" required>
                </div>
                <div class="mb-3">
                    <label class="small">Date</label>
                    <input type="date" name="date" class="form-control form-control-sm" required>
                </div>
                <button type="submit" name="enroll" class="btn btn-light w-100 mt-3" style="color: var(--main-color); font-weight: bold;">Submit Enrollment</button>
            </form>
        </div>

        <div class="col-md-9 p-5">
            <h4 class="mb-4 text-dark" style="border-bottom: 2px solid var(--main-color); display: inline-block;">Active Enrollments</h4>
            
            <?php
            $res = mysqli_query($conn, "SELECT * FROM student JOIN enrollment ON student.StudentId = enrollment.StudentID ORDER BY student.StudentId DESC");
            while ($row = mysqli_fetch_assoc($res)) { ?>
                <div class="card student-card mb-3 shadow-sm p-3">
                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <h6 class="mb-0 text-uppercase fw-bold"><?php echo $row['FirstName']." ".$row['LastName']; ?></h6>
                            <small class="text-muted"><?php echo $row['Email']; ?></small>
                        </div>
                        <div class="col-md-3">
                            <span class="badge badge-course"><?php echo $row['CourseName']; ?></span>
                        </div>
                        <div class="col-md-3 text-muted small">
                            📅 <?php echo $row['EnrollmentDate']; ?>
                        </div>
                        <div class="col-md-2 text-end">
                            <button class="btn btn-sm editBtn" 
                                    style="color: var(--main-color)"
                                    data-id="<?php echo $row['StudentId']; ?>"
                                    data-fn="<?php echo $row['FirstName']; ?>"
                                    data-ln="<?php echo $row['LastName']; ?>"
                                    data-em="<?php echo $row['Email']; ?>"
                                    data-cn="<?php echo $row['CourseName']; ?>"
                                    data-dt="<?php echo $row['EnrollmentDate']; ?>"
                                    data-bs-toggle="modal" data-bs-target="#editModal">Edit</button>
                            <a href="?delete=<?php echo $row['StudentId']; ?>" class="btn btn-sm text-danger ms-2" onclick="return confirm('Delete record?')">Delete</a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">
      <div class="modal-header" style="background: var(--main-color); color: white;">
          <h5 class="modal-title">Update Record</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
          <input type="hidden" name="sid" id="edit_id">
          <label class="small fw-bold">First Name</label>
          <input type="text" name="firstname" id="edit_fn" class="form-control mb-2" required>
          <label class="small fw-bold">Last Name</label>
          <input type="text" name="lastname" id="edit_ln" class="form-control mb-2" required>
          <label class="small fw-bold">Email</label>
          <input type="email" name="email" id="edit_em" class="form-control mb-2" required>
          <label class="small fw-bold">Course</label>
          <input type="text" name="course" id="edit_cn" class="form-control mb-2" required>
          <label class="small fw-bold">Date</label>
          <input type="date" name="date" id="edit_dt" class="form-control mb-2" required>
      </div>
      <div class="modal-footer">
        <button type="submit" name="update" class="btn btn-custom px-4">Save Updates</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('.editBtn').forEach(btn => {
        btn.onclick = function() {
            document.getElementById('edit_id').value = this.dataset.id;
            document.getElementById('edit_fn').value = this.dataset.fn;
            document.getElementById('edit_ln').value = this.dataset.ln;
            document.getElementById('edit_em').value = this.dataset.em;
            document.getElementById('edit_cn').value = this.dataset.cn;
            document.getElementById('edit_dt').value = this.dataset.dt;
        }
    });
</script>
</body>
</html>

