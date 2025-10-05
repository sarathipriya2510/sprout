<?php

use kartik\grid\GridView;
use yii\helpers\Html;
use yii\web\View;
use app\models\StudentCourses;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use app\components\Helper;

$this->params['breadcrumbs'][] = 'Student Information';

?>
<style>
    .modal-lg {
        width: 1000px !important;
    }
</style>
<link href="<?php echo $domainUrl . 'web/lib/css/apps/contacts.css'; ?>" rel="stylesheet" type="text/css"/>
<link href="<?php echo $domainUrl . 'web/lib/css/main.css'; ?>" rel="stylesheet" type="text/css"/>
<div class="row">
    <div class="col-md-6 text-left add-label" style="font-size: 30px">
        <i class="fa fa-address-book-o aria-hidden="true"></i> Student Information
    </div>
    <div class="col-md-6 text-right add-label" style="padding-top: 12px">
        <?= Html::button('New  Student', ['value' => Url::to('create'), 'class' => 'btn btn-success', 'id' => 'modalButton']) ?>
    </div>
</div>

<?php

Modal::begin([
    'header' => '<h4>[New] Student Information</h4>',
    'id' => 'modal',
    'size' => 'modal-lg',
    'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);

echo "<div id ='modalContent'><div class='loader'></div></div>";
Modal::end();
?>

<?php

Modal::begin([
    'header' => '<h4>[Edit] Student Information</h4>',
    'id' => 'update',
    'size' => 'modal-lg',
    'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);

echo "<div id ='modalUpdate'><div class='loader'></div></div>";
Modal::end();
?>


<div class="row layout-top-spacing" id="cancel-row">
    <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing">
        <div class="widget-content widget-content-area br-6">
            <table id="zero-config" class="table table-striped" style="width:100%">
                <thead>
                <tr>
                    <th width="1%">S.No</th>
                    <th>Admission No</th>
                    <th>Student Name</th>
                    <th>Class</th>
                    <th>Section</th>
                    <th>Gender</th>
                    <th>Contact Number</th>
                    <th style="display: none;">Status</th>
                    <th class="no-content">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php
                if (!empty($getData)) {
                    foreach ($getData as $key => $studentData) {
                        ?>
                        <tr>
                            <td><?php echo $key + 1; ?></td>
                            <td><?php echo $studentData['studentmaster']['admission_no'] ?></td>
                            <td><?php echo ucfirst($studentData['studentmaster']['first_name']) . ' ' . ucfirst($studentData['studentmaster']['last_name']) ?></td>
                            <td><?php echo isset($studentData['class']) ? Helper::getGradeInfo($studentData['class']) : ''; ?></td>
                            <td><?php echo isset($studentData['section']) ? Helper::getSectionInfo($studentData['section']) : ''; ?></td>
                            <td><?php echo isset($genderList[$studentData['studentmaster']['gender']])? $genderList[$studentData['studentmaster']['gender']] : ''; ?></td>
                            <td><?php echo $studentData['studentmaster']['father_contact_no'] ?></td>
                            <td style="display: none;">
                                <?php if ($studentData['studentmaster']['status'] == 1) { ?>
                                    <span class="text-success" style="font-weight:bold;">Active</span>
                                <?php } else if ($studentData['studentmaster']['status'] == 2) { ?>
                                    <span class="text-warning" style="font-weight:bold;">Course Completed</span>
                                <?php } else { ?>
                                    <span class="text-danger" style="font-weight:bold;">Inactive</span>
                                <?php } ?></td>
                            <td data-id="<?php echo $studentData['studentmaster']['id']; ?>" class="skip-export"
                                style="width:100px; text-align:center;">
                                <a class="glyphicon glyphicon-edit icons updateData " data-toggle="modal"
                                   data-target="#update"></a>
                                <a class="glyphicon glyphicon-list icons history-item"
                                   href="<?php echo $domainUrl . 'students-information/view?id=' . $studentData['studentmaster']['id'] ?>"></a>

                            </td>
                        </tr>
                    <?php }
                } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->registerJs("
    $(function(){
$('#modalButton').click(function() {
    $('#modal').modal('show')
    .find('#modalContent')
    .load($(this).attr('value'));
   
});
});

 ", View::POS_READY); ?>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>
<script>
    var url = "<?php echo $domainUrl . 'students-information/'; ?>";
    var apiUrl = "<?php echo $domainUrl . 'students-information-api/'; ?>";
    $(document).ready(function () {
        var permissionAccess = <?=$permissionAccess?>;
        console.log('permissionaccess', permissionAccess);
        if (permissionAccess == 1) {
            $("#modalButton").prop("disabled", false);
        } else {
            $("#modalButton").prop("disabled", true);
        }

        var page = 1;
        var current_page = 1;
        var total_page = 0;
        var is_ajax_fire = 0;


        // manageData();


        /* manage data list */
        function manageData() {
            console.log('else');
            $.ajax({
                dataType: 'json',
                // url: url+'api/getData.php',
                url: apiUrl + 'get-admission-details',
                data: {page: page}
            }).done(function (data) {
                console.log('data', data);
                total_page = Math.ceil(data.total / 10);
                current_page = page;
                manageRow(data.data);
                is_ajax_fire = 1;


            });


        }


        /* Get Page Data*/
        function getPageData() {
            console.log('if');
            $.ajax({
                dataType: 'json',
                url: apiUrl + 'get-admission-details',
                data: {page: page}
            }).done(function (data) {
                manageRow(data.data);
            });
        }


        /* Add new Item table row */
        function manageRow(data) {
            var rows = '';
            var count = '';
            $.each(data, function (key, value) {
                var keyValue = key + 1;
                rows = rows + '<tr>';
                rows = rows + '<td>' + keyValue + '</td>';
                rows = rows + '<td>' + value.admissionNo + '</td>';
                rows = rows + '<td>' + value.studentName + '</td>';
                rows = rows + '<td>' + value.class + '</td>';
                rows = rows + '<td>' + value.section + '</td>';
                rows = rows + '<td>' + value.fatherName + '</td>';
                rows = rows + '<td>' + value.contactNumber + '</td>';
                rows = rows + '<td class="skip-export" style="width:100px; text-align:center;"data-id="' + value.id + '">';
                rows = rows + '<a class="glyphicon glyphicon-edit icons updateData hide" data-toggle="modal" data-target="#update"></a>';
                rows = rows + '<a class="glyphicon glyphicon-trash icons remove-item"></a>';
                rows = rows + '</td>';
                rows = rows + '</tr>';
            });


            $("tbody").html(rows);
        }

        $("body").on("click", ".remove-item", function () {
            var id = $(this).parent("td").data('id');
            var c_obj = $(this).parents("tr");
            console.log('deleteid', id);
            swal({
                title: 'Are you sure?',
                text: "You want to delete the data!",
                showCancelButton: true,
                confirmButtonText: 'Delete',
                padding: '2em'
            }).then(function (result) {
                if (result.value) {
                    $.ajax({
                        dataType: 'json',
                        type: 'POST',
                        url: url + 'delete',
                        data: {id: id},
                        beforeSend: function () {
                            $.blockUI({
                                message: 'Please Wait',
                                fadeIn: 800,
                                overlayCSS: {
                                    backgroundColor: '#1b2024',
                                    opacity: 0.8,
                                    zIndex: 1200,
                                    cursor: 'wait'
                                },
                                css: {
                                    border: 0,
                                    color: '#fff',
                                    zIndex: 1201,
                                    padding: 0,
                                    backgroundColor: 'transparent'
                                },
                            });
                        },
                        success: function (data) {
                            $.blockUI({
                                timeout: 1, //unblock after 2 seconds
                            });
                            c_obj.remove();
                            // getPageData();
                            swal({
                                text: "Student Details Deleted Successfully!",
                                type: 'success',
                                padding: '2em'
                            }).then(function (result) {
                                if (result.value) {
                                    location.reload(true);
                                }
                            })
                        },
                        complete: function () {
                        },

                    });

                }
            })

        });
    });
</script>
<script>
    $("body").on("click", ".updateData", function () {
        var id = $(this).parent("td").data('id');
        console.log('ids', id);
        $.ajax({
            url: url + 'update',
            data: {'id': id},
            type: 'POST',
            success: function (data) {
                $('#update').modal('show');
                $('#modalUpdate').empty().append(data);
            }
        });

    });
</script>
<script>
    $(document).ready(function () {
        var table = $('#zero-config').DataTable({
            "dom": "<'dt--top-section'<'row'<'col-12 col-sm-6 d-flex justify-content-sm-start justify-content-center'l><'col-12 col-sm-6 d-flex justify-content-sm-end justify-content-center mt-sm-0 mt-3'f>>>" +
                "<'table-responsive'tr>" +
                "<'dt--bottom-section d-sm-flex justify-content-sm-between text-center'<'dt--pages-count  mb-sm-0 mb-3'i><'dt--pagination'p>>",
            "oLanguage": {
                // "oPaginate": { "sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>', "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>' },
                "sInfo": "Showing page _PAGE_ of _PAGES_",
                "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
                "sSearchPlaceholder": "Search...",
                "sLengthMenu": "Results :  _MENU_",
            },
            "stripeClasses": [],
            "lengthMenu": [20, 40, 60, 80],
            "pageLength": 20
        });
    });
</script>