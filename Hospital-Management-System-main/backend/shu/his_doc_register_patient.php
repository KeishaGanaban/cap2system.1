<?php
	session_start();
	include('assets/inc/config.php');
		if(isset($_POST['add_patient']))
		{
			$pat_fname=$_POST['pat_fname'];
			$pat_lname=$_POST['pat_lname'];	
            $pat_dob = $_POST['pat_dob'];
            $pat_age = $_POST['pat_age'];
            $pat_number=$_POST['pat_number'];
            $pat_addr=$_POST['pat_addr'];
            $pat_phone=$_POST['pat_phone'];
            $pat_type=$_POST['pat_type'];
            $pat_location=$_POST['pat_location'];
            $pat_dr=$_POST['pat_dr'];
            $pat_rd=$_POST['pat_rd'];
            
            $cons = isset($_POST['cons']) ? $_POST['cons'] : []; // Always array
            $other_cons = trim($_POST['other_cons']);
            if (!empty($other_cons)) {
                $cons[] = $other_cons;
            }
            $cons_str = implode(", ", $cons);


            $symptoms = isset($_POST['symptoms']) ? $_POST['symptoms'] : []; // Always array
            $other_symptom = trim($_POST['other_symptom']);
            if (!empty($other_symptom)) {
                $symptoms[] = $other_symptom;
            }
            $symptoms_str = implode(", ", $symptoms); // Final string to store

            //sql to insert captured values
			$query="insert into his_patients (pat_fname, pat_lname, pat_age, pat_dob, pat_number, pat_phone, pat_type, pat_addr, pat_location, pat_dr, pat_rd, cons, symptoms) values(?,?,?,?,?,?,?,?,?,?,?,?,?)";
			$stmt = $mysqli->prepare($query);
			$rc=$stmt->bind_param('sssssssssssss', $pat_fname, $pat_lname, $pat_age, $pat_dob, $pat_number, $pat_phone, $pat_type, $pat_addr, $pat_location, $pat_dr, $pat_rd, $cons_str, $symptoms_str);
			
			if($stmt->execute())
			{
				$success = "Patient Details Added";
			}
			else {
				$err = "Please Try Again Or Try Later";
			}

            $stmt->close();
			
			
		}
?>
<!--End Server Side-->
<!--End Patient Registration-->
<!DOCTYPE html>
<html lang="en">
    
    <!--Head-->
    <?php include('assets/inc/head.php');?>
    <body>

        <!-- Begin page -->
        <div id="wrapper">

            <!-- Topbar Start -->
            <?php include("assets/inc/nav.php");?>
            <!-- end Topbar -->

            <!-- ========== Left Sidebar Start ========== -->
            <?php include("assets/inc/sidebar.php");?>
            <!-- Left Sidebar End -->

            <!-- ============================================================== -->
            <!-- Start Page Content here -->
            <!-- ============================================================== -->

            <div class="content-page">
                <div class="content">

                    <!-- Start Content-->
                    <div class="container-fluid">
                        
                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box">
                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="his_doc_dashboard.php">Dashboard</a></li>
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Patients</a></li>
                                            <li class="breadcrumb-item active">Add Patient</li>
                                        </ol>
                                    </div>
                                    <h4 class="page-title">Add Patient Details</h4>
                                </div>
                            </div>
                        </div>     
                        <!-- end page title --> 
                        <!-- Form row -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="header-title">Fill all fields</h4>
                                        <!--Add Patient Form-->
                                        <form method="post">
                                            <div class="form-row">
                                                <div class="form-group col-md-6">
                                                    <label for="inputEmail4" class="col-form-label">First Name</label>
                                                    <input type="text" required="required" name="pat_fname" class="form-control" id="inputEmail4" placeholder="Patient's First Name">
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="inputPassword4" class="col-form-label">Last Name</label>
                                                    <input required="required" type="text" name="pat_lname" class="form-control"  id="inputPassword4" placeholder="Patient`s Last Name">
                                                </div>
                                            </div>

                                            <div class="form-row">
                                                <div class="form-group col-md-6">
                                                    <label for="inputEmail4" class="col-form-label">Date Of Birth</label>
                                                    <input type="date" required="required" name="pat_dob" class="form-control" id="inputEmail4">
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="inputPassword4" class="col-form-label">Age</label>
                                                    <input required="required" type="text" name="pat_age" class="form-control"  id="inputPassword4" placeholder="Patient`s Age">
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label for="inputAddress" class="col-form-label">Address</label>
                                                <input required="required" type="text" class="form-control" name="pat_addr" id="inputAddress" placeholder="Patient's Addresss">
                                            </div>

                                            <div class="form-row">
                                                <div class="form-group col-md-6">
                                                    <label for="inputCity" class="col-form-label">Mobile Number</label>
                                                    <input required="required" type="text" name="pat_phone" class="form-control" id="inputCity">
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="inputState" class="col-form-label">Sex</label>
                                                    <select id="inputState" required="required" name="pat_type" class="form-control">
                                                        <option>Choose</option>
                                                        <option>Male</option>
                                                        <option>Female</option>
                                                    </select>
                                                </div>
                                                <div class="form-group col-md-4">
                                                    <label for="inputCity" class="col-form-label">Location</label><br>
                                                    <select name="pat_location" class="form-control">
                                                        <option value="Abra"> Abra</option>
                                                        <option value="Apayao"> Apayao</option>
                                                        <option value="Benguet"> Benguet</option>
                                                        <option value="Ifugao"> Ifugao</option>
                                                        <option value="Kalinga"> Kalinga</option>
                                                        <option value="Mountain Province"> Mountain Province</option>
                                                        <option value="Baguio City"> Baguio City</option>
                                                    </select>
                                                </div>
                                                <div class="form-group col-md-4">
                                                    <label for="inputCity" class="col-form-label">Patient Condition</label><br>
                                                    <label><input type="checkbox" name="cons[]" value="None"> None</label><br>
                                                    <label><input type="checkbox" name="cons[]" value="Asthma"> Asthma</label><br>
                                                    <label><input type="checkbox" name="cons[]" value="Hypertension"> Hypertension</label><br>
                                                    <label><input type="checkbox" name="cons[]" value="Diabetes"> Diabetes</label><br>
                                                    <label><input type="checkbox" name="cons[]" value="COPD"> COPD</label><br>
                                                    <label><input type="checkbox" name="cons[]" value="Heart Disease"> Heart Disease</label><br>
                                                    <label><input type="checkbox" name="cons[]" value="Stroke"> Stroke</label><br>
                                                    <label><input type="checkbox" name="cons[]" value="Arthritis"> Arthritis</label><br>
                                                    <label><input type="checkbox" name="cons[]" value="Chronic Kidney Disease"> Chronic Kidney Disease</label><br>
                                                    <label><input type="checkbox" name="cons[]" value="Depression"> Depression</label><br>
                                                    <label><input type="checkbox" name="cons[]" value="Anxiety"> Anxiety</label><br>
                                                    <label><input type="checkbox" name="cons[]" value="Chronic Pain"> Chronic Pain</label><br>
                                                    <label><input type="checkbox" name="cons[]" value="Cancer"> Cancer</label><br>
                                                    <label><input type="checkbox" name="cons[]" value="Obesity"> Obesity</label><br>
                                                    <label><input type="checkbox" name="cons[]" value="Osteoporosis"> Osteoporosis</label><br>
                                                    <label><input type="checkbox" name="cons[]" value="Alxheimer's Disease"> Alxheimer's Disease</label><br>
                                                    <label><input type="checkbox" name="cons[]" value="Parkinson's Disease"> Parkinson's Disease</label><br>
                                                    <label><input type="checkbox" name="cons[]" value="HIV/AIDS"> HIV/AIDS</label><br>
                                                    <label><input type="checkbox" name="cons[]" value="Sleep Apnea"> Sleep Apnea</label><br>
                                                    <label><input type="checkbox" name="cons[]" value="Migraine"> Migraine</label><br>
                                                    <label>Other:<input type="text" name="other_cons"></label><br>
                                                </div>
                                                <div class="form-group col-md-4">
                                                    <label for="inputCity" class="col-form-label">Patient Symptoms: </label><br>
                                                    <label><input type="checkbox" name="symptoms[]" value="Fever"> Fever</label><br>
                                                    <label><input type="checkbox" name="symptoms[]" value="Cough"> Cough</label><br>
                                                    <label><input type="checkbox" name="symptoms[]" value="Headache"> Headache</label><br>
                                                    <label><input type="checkbox" name="symptoms[]" value="Fatigue"> Fatigue</label><br>
                                                    <label><input type="checkbox" name="symptoms[]" value="Shortness of Breath"> Shortness of Breath</label><br>
                                                    <label><input type="checkbox" name="symptoms[]" value="Nausea"> Nausea</label><br>
                                                    <label><input type="checkbox" name="symptoms[]" value="Sore Throat"> Sore Throat</label><br>
                                                    <label><input type="checkbox" name="symptoms[]" value="Loss of Taste or Smell"> Loss of Taste or Smell</label><br>
                                                    <label>Other:<input type="text" name="other_symptom"></label><br>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="inputCity" class="col-form-label">Date Recorded</label>
                                                    <input required="required" type="date" name="pat_dr" class="form-control" id="inputCity">
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="inputCity" class="col-form-label">Request Date</label>
                                                    <input required="required" type="date" name="pat_rd" class="form-control" id="inputCity">
                                                </div>
                                                <div class="form-group col-md-2" style="display:none">
                                                    <?php 
                                                        $length = 5;    
                                                        $patient_number =  substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,$length);
                                                    ?>
                                                    <label for="inputZip" class="col-form-label">Patient Number</label>
                                                    <input type="text" name="pat_number" value="<?php echo $patient_number;?>" class="form-control" id="inputZip">
                                                </div>
                                            </div>
                                        <button type="submit" name="add_patient" class="ladda-button btn btn-primary" data-style="expand-right">Add Patient</button>
                                        </form>
                                        <!--End Patient Form-->
                                    </div> <!-- end card-body -->
                                </div> <!-- end card-->
                            </div> <!-- end col -->
                        </div>
                        <!-- end row -->

                    </div> <!-- container -->

                </div> <!-- content -->

                <!-- Footer Start -->
                <?php include('assets/inc/footer.php');?>
                <!-- end Footer -->

            </div>

            <!-- ============================================================== -->
            <!-- End Page content -->
            <!-- ============================================================== -->


        </div>
        <!-- END wrapper -->

       
        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        <!-- Vendor js -->
        <script src="assets/js/vendor.min.js"></script>

        <!-- App js-->
        <script src="assets/js/app.min.js"></script>

        <!-- Loading buttons js -->
        <script src="assets/libs/ladda/spin.js"></script>
        <script src="assets/libs/ladda/ladda.js"></script>

        <!-- Buttons init js-->
        <script src="assets/js/pages/loading-btn.init.js"></script>
        
    </body>

</html>

