<?php include'header.php'; ?>

 <!-- Results Section -->
  <section class="main-section">
    <div class="card">
      <h2>CHECK YOUR RESULT</h2>
      <form action="view_result.php" method="GET">
        <div class="form-group">
          <label for="roll">Enter Roll Number</label>
          <input type="text" name="rollno" placeholder="E.g. 123456" required>
        </div>
        <div class="form-group">
          <label for="roll">DOB</label>
          <input type="date" name="dob" placeholder="Date Of Birth" required>
        </div>
        <button type="submit">Submit</button>
      </form>
    </div>
  </section>

<?php include'footer.php'; ?>
