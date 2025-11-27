
  <div class="row-fluid">
                        <!-- block -->
 <div class="block">
 <div class="navbar navbar-inner block-header">
<div class="muted pull-left"><i class="icon-plus-sign icon-large"> Register New member</i></div>
</div>
<div class="block-content collapse in">
                                <div class="span12">
								
								 <!--------------------form------------------->
								<form method="post">

                <div class="control-group">
    <p>
        <div class="controls">
            <p>
                <input class="input focused" name="image" id="focusedInput" type="file" placeholder = "upload photo" accept="image/*" required>
            </p>
        </div>
    </p>
</div>

					<div class="control-group">
                                <p> <div class="controls">
                                   <p>
                                     <input class="input focused" name="fname" id="focusedInput" type="text" placeholder = "First Name" required> 
                                   </p>
                                 </div>
                                  </div>
								  </p>
                  
								  <div class="control-group">
                                <p> <div class="controls">
                                   <p>
                                     <input class="input focused" name="sname" id="focusedInput" type="text" placeholder = "Surname" required> 
                                   </p>
                                 </div>
                                  </div>
								  <div class="control-group">
                                <p> <div class="controls">
                                   <p>
                                     <input class="input focused" name="lname" id="focusedInput" type="text" placeholder = "Last name" required> 
                                   </p>
                                 </div>
                                  </div>
								  <div class="control-group">
                                <p> <div class="controls">
                                   <p>
                                      <select class="input focused" name="KooTee" id="focusedInput" required="required" type="text">
                                            <option value="Select Gender">Koo/Tee</option>
                                            <option value="Male">KOO</option>
                                            <option value="Female">Tee</option>

                                        </select>  
                                   </p>
                                 </div>
                                  </div>
								  </p>
								  <div class="control-group">
                                <p> <div class="controls">
                                <p>
    <select class="input focused" name="Qaxana" id="focusedInput" required="required">
        <option value="">Select Qaxana</option>
        <option value="Manaaru qaxana">Manaaru qaxana</option>
        <option value="Anteenu qaxana">Anteenu qaxana</option>
        <option value="Adis Katamu qaxana">Adis Katamu qaxana</option>
        <option value="Hospitalete qaxana">Hospitalete qaxana</option>
    </select>
</p>
                                 </div>
                                  </div>
								  </p>
								  <div class="control-group">
    <div class="controls">
        <p>
            <input class="input focused" name="Ilamate Base" id="focusedInput" type="text" placeholder="Ilamate base" required>
        </p>
    </div>
</div>
								  </p>
								<div class="control-group">
                                <p> <div class="controls">
                                <p>
    <select class="input focused" name="Loosu Qeecha" id="focusedInput" required="required">
        <option value="">Select Loosu Qeecha</option>
        <option value="Mangistete Loosasincho">Mangistete Loosasincho</option>
        <option value="Nagaade/Dadalaanco">Nagaade/Dadalaanco</option>
        <option value="Tamaare">Tamaare</option>
        <option value="Baato Loosire Gala">Baato Loosire Gala</option>
        <option value='Saada Ce"a'>Saada Ce"a</option>
    </select>
</p>
                                 </div>
                                  </div>
								  </p>		
										
										<div class="control-group">
                                <p> <div class="controls">
                                   <p>
                                   <select class="input focused" name="soqansho" id="focusedInput" required>
    <option value="">Soqanshote dana</option>
    <option value="None">None</option>
    <option value="Geercho">Cherchete Geercho</option>
    <option value="Qeese">Cherchete Qeese </option>
    <option value="wongelaancho">wongelaancho </option>
    <option value="kuaare">Kuaare </option>
    <option value="worshipe">worshipete masagaancho </option>
    <option value="Diyaqoone">Diyaqoone</option>
    <option value="tsalote">Tsalote</option>
    <option value="wongelu siricite">Wongelu siricite</option>
    <option value="muuziqanna soundete ogeesa">Muuziqa / Teknishaane</option>
    <option value="Quraabe Abaale">Quraabe Abaale</option>
</select> 
                                   </p>
                                 </div>
                                  </div>
								  </p>
									<div class="control-group">
                                <p> <div class="controls">
                                   <p>
                                     <input class="input focused" name="mobile" id="focusedInput" type="text" placeholder = "mobile number" required> 
                                   </p>
                                 </div>
                                  </div>
								  </p>
								  <div class="control-group">
                                <p> <div class="controls">
                                   <p>
                                     <input class="input focused" name="email" id="focusedInput" type="email" placeholder = "Email" > 
                                   </p>
                                 </div>
                                  </div>
								  </p>
								 							 
								  </p>
								  <div class="control-group">
                                <p> <div class="controls">
                                   <p>
                                     <input class="input focused" name="password" id="focusedInput" type="password" placeholder = "password " required> 
                                   </p>
                                 </div>
                                  </div>
								  </p>
                                    </div>
										
                                
                                        
										<div class="control-group">
                                          <div class="controls">
 <button name="save" class="btn btn-info" id="save" data-placement="right" title="Click to Save"><i class="icon-plus-sign icon-large"> Save</i></button>
												<script type="text/javascript">
	                                            $(document).ready(function(){
	                                            $('#save').tooltip('show');
	                                            $('#save').tooltip('hide');
	                                            });
	                                            </script>
                                          </div>
                                        </div>
                                </form>
								
								</div>
                            </div>
                        </div>
                        <!-- /block -->
                  				 
                        <?php
if (isset($_POST['save'])) {
    $fname = $_POST['fname'];
    $sname = $_POST['sname'];
    $lname = $_POST['lname'];
    $KooTee = $_POST['KooTee'];
    $ilamateBase = $_POST['ilamateBase'];
    $LoosuQeecha = $_POST['LoosuQeecha'];
    $soqansho = $_POST['soqansho'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check if image file is a actual image or fake image
        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if ($check !== false) {
            // Check file size (5MB max)
            if ($_FILES["image"]["size"] <= 5000000) {
                // Allow certain file formats
                if ($imageFileType == "jpg" || $imageFileType == "png" || $imageFileType == "jpeg" || $imageFileType == "gif") {
                    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                        // File is uploaded successfully
                        $thumbnail = $target_file;
                    } else {
                        echo "Sorry, there was an error uploading your file.";
                        $thumbnail = "uploads/none.png";
                    }
                } else {
                    echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
                    $thumbnail = "uploads/none.png";
                }
            } else {
                echo "Sorry, your file is too large.";
                $thumbnail = "uploads/none.png";
            }
        } else {
            echo "File is not an image.";
            $thumbnail = "uploads/none.png";
        }
    } else {
        $thumbnail = "uploads/none.png";
    }

    $query = @mysqli_query($conn, "SELECT * FROM members2 WHERE mobile = '$mobile'") or die(mysqli_error());
    $count = mysqli_num_rows($query);

    if ($count > 0) { ?>
        <script>
            alert('This member Already Exists');
        </script>
    <?php
    } else {
        mysqli_query($conn, "INSERT INTO members2 (fname, sname, lname, KooTee, ilamateBase, LoosuQeecha, soqansho,  mobile, email, thumbnail, password, id) 
        VALUES ('$fname', '$sname', '$lname', '$KooTee', '$ilamateBase', '$LoosuQeecha', '$soqansho',  '$mobile', '$email', '$thumbnail', '$password', '$mobile')") or die(mysqli_error());

        mysqli_query($conn, "INSERT INTO activity_log (date, username, action) VALUES (NOW(), '$admin_username', 'Added member $mobile')") or die(mysqli_error());
    ?>
        <script>
            window.location = "add_members.php";
            $.jGrowl("member Successfully added", {
                header: 'member add'
            });
        </script>
<?php
    }
}
?>
}
}
?>