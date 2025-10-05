                <?php
                $currentDate = date('d-m-Y');

                $this->params['breadcrumbs'][] = 'Student Information';
                ?>

                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
                <style>
                  body {
                    background-color: #f8f9fa;
                  }

                  .card-custom {
                    background: white;
                    border-radius: 12px;
                    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
                    padding: 20px;
                  }

                  .draggable {
                    padding: 12px;
                    margin: 6px 0;
                    background: white;
                    border-radius: 6px;
                    border: 1px solid #ddd;
                    cursor: grab;
                    transition: 0.2s ease-in-out;
                    display: flex;
                    align-items: center;
                    gap: 10px;
                  }

                  .draggable:hover {
                    background: #f1f1f1;
                    transform: scale(1.02);
                  }

                  #studentList,
                  #updatedList {
                    min-height: 250px;
                    border: 2px dashed #ccc;
                    border-radius: 8px;
                    padding: 10px;
                    background: #fff;
                    transition: 0.3s;
                  }

                  #studentList:hover,
                  #updatedList:hover {
                    background: #eef2f6;
                  }

                  .btn-custom {
                    transition: 0.3s ease;
                    font-weight: bold;
                    padding: 10px 15px;
                  }

                  .btn-custom:hover {
                    transform: scale(1.05);
                  }

                  .selected {
                    background-color: #c3e6cb !important;
                  }

                  label {
                    font-weight: 600;
                  }
                </style>
              
                  <link href="<?php echo $domainUrl . 'web/lib/css/apps/contacts.css'; ?>" rel="stylesheet" type="text/css" />
                  <link href="<?php echo $domainUrl . 'web/lib/css/main.css'; ?>" rel="stylesheet" type="text/css" />


                  <div><label class="labelname">From Academic Year</label><br><br></div>
                  <input type="hidden" value="<?php echo $currentDate ?>" id="admission_date" name="joiningDate">
                  <div class="row">
                  <div class="col-md-1"></div>
                    <div class="col-md-3">
                      <label>Academic Year <span class="required" style="color:red">*</span></label>
                      <select class="selectpicker show-menu-arrow" id="academic_year" name="academicYear" data-live-search="true">
                        <option value="">Please select </option>
                        <?php

                        foreach ($academicYearList as $key1 => $academicYear) {
                          $selected = '';
                          $selectedAcademicYear = \app\components\Helper::getAcademicYearInfo($getPrevID);
                          if ($selectedAcademicYear == $academicYear) {
                            $selected = "selected";
                          }
                        ?>
                          <option data-tokens="<?php echo $key1; ?>" value="<?php echo $key1; ?>" <?= $selected ?>><?php echo $academicYear; ?></option>
                        <?php } ?>

                      </select>
                    </div>

                    <div class="col-md-3">
                      <label>Class<span class="required" style="color:red">*</span></label><br>
                      <select class="selectpicker show-menu-arrow" id="class" name="class" data-style="form-control" data-live-search="true">
                        <option value="">Please select </option>
                        <?php

                        foreach ($gradeList as $key2 => $grade) {

                        ?>
                          <option value="<?php echo $key2; ?>"><?php echo $grade; ?></option>
                        <?php } ?>
                      </select>
                    </div>

                    <div class="col-md-3">
                      <div class="contact-name" style="padding-top: 0px;">
                        <label>Section <span class="required" style="color:red">*</span></label><br>
                        <i class="flaticon-user-11"></i>
                        <select class="selectpicker show-menu-arrow" id="section" name="section" data-style="form-control" data-live-search="true">
                          <option value="">Please select </option>
                          <?php

                          foreach ($sectionsList as $key3 => $section) {

                          ?>
                            <option value="<?php echo $key3; ?>"><?php echo $section; ?></option>
                          <?php } ?>
                        </select>
                        <span> &nbsp;</span>
                        <h5 class="error-msg8 hide text-danger" id="err8" style="font-size: 11px;"> </h5>
                      </div>
                    </div>

                  </div>

<br>
                  <div><label class="labelname">To Academic Year</label></div><br>
                  <div class="row">
                  <div class="col-md-1"></div>
                    <div class="col-md-3">
                      <div class="contact-name" style="padding-top: 0px;">
                        <label>Academic Year <span class="required" style="color:red">*</span>&nbsp;&nbsp;&nbsp;&nbsp;</label>
                        <i class="flaticon-user-11"></i>
                        <select class="selectpicker show-menu-arrow" id="newacademicyear" name="newacademicYear" data-style="form-control" data-live-search="true">

                          <option value="">Please select </option>
                          <?php

                          foreach ($academicYearList as $key1 => $academicYear) {
                            $selected = '';
                            $selectedAcademicYear = \app\components\Helper::getAcademicYearInfo($getcurrentAcademicYear);
                            if ($selectedAcademicYear == $academicYear) {
                              $selected = "selected";
                            }
                          ?>
                            <option data-tokens="<?php echo $key1; ?>" value="<?php echo $key1; ?>" <?= $selected ?>><?php echo $academicYear; ?></option>
                          <?php } ?>

                        </select>
                        <span> &nbsp;</span>
                        <h5 class="error-msg7 hide text-danger" id="err7" style="font-size: 11px;"> </h5>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="contact-name" style="padding-top: 0px;">
                        <label> Promoted Class <span class="required" style="color:red">*</span>&nbsp;&nbsp;&nbsp;&nbsp;</label>
                        <i class="flaticon-user-11"></i>
                        <select class="selectpicker show-menu-arrow" id="newclass" name="newclass" data-style="form-control" data-live-search="true">
                          <option value="">Please select </option>
                          <?php

                          foreach ($gradeList as $key2 => $grade) {

                          ?>
                            <option value="<?php echo $key2; ?>"><?php echo $grade; ?></option>
                          <?php } ?>
                        </select>
                        <span> &nbsp;</span>
                        <h5 class="error-msg7 hide text-danger" id="err7" style="font-size: 11px;"> </h5>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="contact-name" style="padding-top: 0px;">
                        <label> Promoted Section <span class="required" style="color:red">*</span>&nbsp;&nbsp;&nbsp;&nbsp;</label>
                        <i class="flaticon-user-11"></i>
                        <select class="selectpicker show-menu-arrow" id="newsection" name="newsection" data-style="form-control" data-live-search="true">
                          <option value="">Please select </option>
                          <?php

                          foreach ($sectionsList as $key3 => $section) {

                          ?>
                            <option value="<?php echo $key3; ?>"><?php echo $section; ?></option>
                          <?php } ?>
                        </select>
                        <span> &nbsp;</span>
                        <h5 class="error-msg8 hide text-danger" id="err8" style="font-size: 11px;"> </h5>
                      </div>
                    </div>
                  </div>



                  <div class="container mt-5">

                    <!-- <h2 class="text-center mb-4">Move Students to the Next Academic Year</h2> -->

                    <div class="row">
                      <!-- Existing Year -->
                      <div class="col-md-5">
                        <div class="card card-custom">
                          <h5 class="text-center">Existing Year: <span class="text-danger">2024</span></h5>
                          <div class="mb-2">
                            <label><input type="checkbox" id="selectAll"> Select All</label>
                            <label class="ms-2"><input type="checkbox" id="deselectAll"> Deselect All</label>
                          </div>
                          <div id="studentList" class="p-3">


                          </div>
                        </div>
                      </div>

                      <!-- Move Buttons -->
                      <div class="col-md-2 text-center d-flex flex-column justify-content-center align-items-center">
                        <button id="moveSelected" class="btn btn-primary btn-custom mb-2">Move Selected →</button>
                        <button id="moveBackSelected" class="btn btn-warning btn-custom">← Move Back</button>
                      </div>

                      <!-- Current Year -->
                      <div class="col-md-5">
                        <div class="card card-custom">
                          <h5 class="text-center">Current Year: <span class="text-success">2025</span></h5>
                          <div id="updatedList" class="p-3"></div>
                        </div>
                      </div>
                    </div>

                    <div class="text-center mt-4">
                      <button id="updateYear" class="btn btn-success btn-custom">Approve Promotion</button>
                    </div>
                  </div>

                  <script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>
                  <script>
                    $(document).ready(function() {

                      var selectedOldAcademicYear = $("#academic_year option:selected").text();
                      var selectedNewAcademicYear = $("#newacademicyear option:selected").text();

                      $(".text-danger").html(selectedOldAcademicYear);

                      $(".text-success").html(selectedNewAcademicYear);
                      $("#academic_year").attr("disabled", "disabled");

                      $("#newacademicyear").attr("disabled", "disabled");

                      $('#admission_date').datepicker({
                        format: 'dd-mm-yyyy'
                      });

                      $("#academic_year").selectpicker({
                        'noneSelectedText': 'Please select'
                      });
                      $("#class").selectpicker({
                        'noneSelectedText': 'Please select'
                      });
                      $("#section").selectpicker({
                        'noneSelectedText': 'Please select'
                      });
                      $("#newacademicyear").selectpicker({
                        'noneSelectedText': 'Please select'
                      });
                      $("#newclass").selectpicker({
                        'noneSelectedText': 'Please select'
                      });
                      $("#newsection").selectpicker({
                        'noneSelectedText': 'Please select'
                      });



                      // Select All functionality
                      $("#selectAll").click(function() {
                        $(".studentCheckbox").prop('checked', this.checked).trigger("change");
                      });

                      // Deselect All functionality
                      $("#deselectAll").click(function() {
                        $(".studentCheckbox").prop('checked', false).trigger("change");
                      });

                      // Checkbox selection highlighting
                      $(document).on("change", ".studentCheckbox", function() {
                        $(this).closest(".draggable").toggleClass("selected", this.checked);
                      });

                      // Dragging logic
                      function setupDrag(container) {
                        $(container).on("dragstart", ".draggable", function(event) {
                          let selectedItems = $(".studentCheckbox:checked").closest(".draggable");
                          if (selectedItems.length === 0) {
                            selectedItems = $(this);
                          }
                          let draggedData = selectedItems.map(function() {
                            return $(this).prop('outerHTML');
                          }).get();
                          event.originalEvent.dataTransfer.setData("text/plain", JSON.stringify(draggedData));
                          selectedItems.addClass("dragging");
                        });

                        $(container).on("dragover", function(event) {
                          event.preventDefault();
                        });

                        $(container).on("drop", function(event) {
                          event.preventDefault();
                          let draggedData = JSON.parse(event.originalEvent.dataTransfer.getData("text/plain"));
                          $(this).append(draggedData.join(""));
                          $(".dragging").remove();
                        });
                      }

                      setupDrag("#studentList");
                      setupDrag("#updatedList");

                      // Move Selected Students
                      $("#moveSelected").click(function() {
                        $(".studentCheckbox:checked").each(function() {
                          let student = $(this).closest(".draggable");
                          $("#updatedList").append(student);
                        });
                      });

                      // Move Back Selected Students
                      $("#moveBackSelected").click(function() {
                        $("#updatedList .studentCheckbox:checked").each(function() {
                          let student = $(this).closest(".draggable");
                          $("#studentList").append(student);
                        });
                      });

                      // Update Year (Simulated)
                      $("#updateYear").click(function() {
                        let movedStudents = [];
                        $("#updatedList .draggable").each(function() {

                          if ($(this).find(".studentCheckbox").prop("checked")) {
                            movedStudents.push($(this).data("id")); // Push only the selected IDs
                          }
                        });

                        if (movedStudents.length > 0) {

                          var studentId = movedStudents.join(", ");
                          console.log('studentId===', studentId);
                          var academicYear = $('#academic_year').val();
                          var newacademicYear = $('#newacademicyear').val();
                          var className = $('#class').val();
                          var section = $('#section').val();
                          var newclassName = $('#newclass').val();
                          var newsection = $('#newsection').val();
                          var joiningdate = $('#admission_date').val();

                          $.ajax({
                            url: url + 'update-student-promotion',
                            data: {
                              'academicYear': academicYear,
                              'newacademicYear': newacademicYear,
                              'joiningDate': joiningdate,
                              'newacademicYear': newacademicYear,
                              'studentId': studentId,
                              'oldclassName': className,
                              'oldsection': section,
                              'newclassName': newclassName,
                              'newsection': newsection
                            },
                            type: 'POST',
                            success: function(response) {
                              console.log('resposnse==', response);
                              if (typeof response === "string") {
                                response = JSON.parse(response);
                              }
                              if (response.status === 'success') {
                                console.log('success inside==');
                                swal({
                                  text: 'Students Promoted Successfully', // Shows success message from response
                                  icon: 'success',
                                  padding: '2em'
                                }).then(function(result) {
                                  if (result.value) {
                                    location.reload(true);
                                  }
                                });
                              } else {
                                console.log('success response==', response.message);
                                swal({
                                  title: "Error!",
                                  text: response.message + "\n" + (response.errors ? response.errors.join("\n") : ''),
                                  icon: 'error',
                                  padding: '2em'
                                });
                              }
                            },
                            error: function(xhr, status, error) {
                              console.log('error 3rd place==');
                              swal({
                                title: "Request Failed!",
                                text: "Something went wrong. Please try again.",
                                icon: 'error',
                                padding: '2em'
                              });
                            }
                          });


                        } else {
                        
                          swal({
                                  title: "Error!",
                                  text: ('No students selected.'),
                                  icon: 'error',
                                  padding: '2em'
                                });

                        }
                      });


                      var url = "<?php echo $domainUrl . 'student-promotion/'; ?>";

                      $("#newclass").on("change", function() {

                        // alert("No students selected.");
                        var newSection = $("#newsection").val();
                        var newClass = $("#newclass").val();
                        var newacademicYear = $("#newacademicyear").val();

                        var oldClass = $("#class").val();
                        var oldSection = $("#section").val();
                        var oldacademicYear = $("#academic_year").val();

                        console.log('newClass--', newClass);
                        console.log('newSection--', newSection);
                        $("#studentList").empty()

                        $.ajax({
                          url: url + 'get-student-details',
                          data: {
                            'oldacademicYear': oldacademicYear,
                            'oldClass': oldClass,
                            'oldSection': oldSection,
                            'academicYear': newacademicYear,
                            'className': newClass,
                            'section': newSection,
                          },
                          type: 'POST',
                          success: function(response) {
                            var data = JSON.parse(response);
                            console.log('data', data);
                            $.each(data.studentsList, function(key, value) {
                              var item = `
                  <div class="draggable" draggable="true" data-id="${key}">
                    <input type="checkbox" class="studentCheckbox"> ${value}
                  </div>
                `;

                              $("#studentList").append(item);
                            });
                          },
                          error: function(error) {
                            console.log(error);
                          }
                        });


                      });



                      $("#newsection").on("change", function() {
                        var section = $(this).val();
                        var className = $("#class").val();

                        var academicYear = $("#academic_year").val();
                        if (className == '') {
                          $('#error-message').removeClass("hide");
                          $('#error-message').html("Please Select Class");
                          return false;
                        } else {
                          $('#error-message').addClass("hide");
                        }
                        var newSection = $("#newsection").val();
                        var newClass = $("#newclass").val();
                        var newacademicYear = $("#newacademicyear").val();

                        var oldClass = $("#class").val();
                        var oldSection = $("#section").val();
                        var oldacademicYear = $("#academic_year").val();
                        $("#studentList").empty()
                        $.ajax({
                          url: url + 'get-student-details',
                          data: {
                            'oldacademicYear': oldacademicYear,
                            'oldclassName': oldClass,
                            'oldSection': oldSection,
                            'academicYear': newacademicYear,
                            'className': newClass,
                            'section': newSection,
                          },
                          type: 'POST',
                          success: function(response) {
                            var data = JSON.parse(response);
                            console.log('data1--section', data);

                            $.each(data.studentsList, function(key, value) {
                              console.log('data1--value', value);
                              console.log('data1--key', key);
                              var item = `
                  <div class="draggable" draggable="true" data-id="${key}">
                    <input type="checkbox" class="studentCheckbox"> ${value}
                  </div>
                `;

                              $("#studentList").append(item);

                            });
                          },
                          error: function(error) {
                            console.log(error);
                          }
                        });

                      });



                    });
                  </script>
