<?php

use kartik\grid\GridView;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use kartik\builder\FormGrid;
use kartik\builder\Form;

$this->params['breadcrumbs'][] = 'Available Stock Details';

?>
<style>
    .revenue {
        background-color: #ab4293;
    }

    thead a {
        color: white !important;

    }

    #modalPaymentinButton {
        height: 50px;
        width: 152px;
        border-radius: 10px;
        background-color: #00B300 !important;
        font-size: 15px;
        font-weight: bold;
        color: white;
        border-color: #00B300 !important;
    }

    #modalPaymentoutButton {
        height: 50px;
        width: 152px;
        border-radius: 10px;
        background-color: #0a0499 !important;
        font-size: 15px;
        font-weight: bold;
        color: white;
        border-color: #0a0499 !important;
    }

    #detailviewButton {
        height: 30px;
        width: 100px;
        border-radius: 10px;
        background-color: #ff208b !important;
        font-size: 13px;
        font-weight: bold;
        color: white;
        border-color: #ff208b !important;
    }

    .widget.widget-bank {
        background: #eab718;
        border-radius: 10px;
        color: white;
    }

    .widget.widget-cash {
        background: #6c3de5;
        border-radius: 10px;
        color: white;
    }

    .widget.widget-pettycash {
        background: #fd002c;
        border-radius: 10px;
        color: white;
    }

    .iconpick {
        color: red;
    }

    .date {
        text-align: right;
        font-family: cambria;
        font-size: 14px !important;
    }

    .datepick {
        height: 42px;
        padding: 6px;
        width: 100% !important;
        border-radius: 4px;
        border: 2px solid #D5D5D5;
        text-indent: 40px;
        color: red;
    }

    .ranges {
        display: none;
    }

    #color {
        color: green;
        font-size: 20px !important;
    }

    .itemId {
        color: rgb(241, 6, 6) !important;
        width: 100% !important;
        height: 40px !important;
        border-width: 1px !important;
        border-style: solid !important;
        border-color: rgb(213, 213, 213) !important;
        border-image: initial !important;
        font-weight: bold;
        font-size: 13px;
    }

    .feestype {
        color: rgb(241, 6, 6) !important;
        width: 100% !important;
        height: 40px !important;
        border-width: 1px !important;
        border-style: solid !important;
        border-color: rgb(213, 213, 213) !important;
        border-image: initial !important;
        font-weight: bold;
        font-size: 13px;
    }

    .btn-danger {
        margin-top: 30px;
    }

    .btn {
        font-weight: bold !important;
        padding: 4px 20px !important;
        line-height: 25px !important;
        margin-top: 7px;
    }

    .search-container {
        background: #d8d5cd;
        border-radius: 10px;
        color: red;
        margin-top: 10px;

    }

    .period {
        margin-top: 2px;
        font-size: 12px;
        color: red;
        font-weight: 600;
    }

    .downloadstyle {
        font-size: 12px;
        font-weight: bold;
    }

    .searchbutton {
        margin-top: 30px;
    }

    .widget-title1 {
        font-size: 15px;
        font-weight: bold;
    }

    .widget.widget-info {
        background-color: #979112 !important;
    }

    .widget-infos {
        background-color: #7a7e07;
        font-weight: bold;
        text-align: center;
    }

    .widget-infos1 {
        background-color: #1e0545;
        font-weight: bold;
        text-align: center;
    }

    .widget-infos2 {
        background-color: #8d2b1b;
        font-weight: bold;
        text-align: center;
    }
</style>
<link href="<?php echo $domainUrl . 'web/lib/css/apps/contacts.css'; ?>" rel="stylesheet" type="text/css" />
<link href="<?php echo $domainUrl . 'web/lib/css/main.css'; ?>" rel="stylesheet" type="text/css" />
<div class="row">
    <div class="col-md-6 text-left add-label" style="font-size: 30px">
        <i class="fa fa-briefcase aria-hidden=" true"></i> Available Stock Details
    </div>

</div>


    <div class="row">

        <div class="col-md-3">
            <?php
            echo FormGrid::widget([
                'formName' => 'report',
                'rows' => [
                    [
                        'attributes' => [

                            'type' => [
                                'type' => Form::INPUT_DROPDOWN_LIST,
                                'items' => $itemList,
                                'options' => ['prompt' => 'All', 'class' => ' from-control itemId'],
                                'value' => $itemId,
                                'label' => 'Item Name',
                                'labelOptions' => ['class' => 'form control-label', 'style' => 'color:red;font-size:12px;'],
                            ],

                        ],

                    ],

                ]
            ]);
            ?>
        </div>

        <div class="col-md-1">

            <?= Html::submitButton('Search', ['class' => 'btn btn-danger btnformat searchbutton', 'id' => 'searchdate']) ?>
        </div>
    </div>
    <br>

<div class="row layout-top-spacing" id="cancel-row">
    <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing">
        <div class="widget-content widget-content-area br-6">
            <table id="zero-config" class="table table-striped" style="width:100%">
                <thead>
                    <tr>
                        <th width="1%">S.No</th>
                        <th>Item </th>
                        <th>Available Quantity</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (!empty($getData)) {
                        foreach ($getData as $key => $stockData) {
                    ?>
                            <tr>
                                <td><?php echo $key + 1; ?></td>
                                <td><?php echo isset($stockData['item_id']) ? $itemList[$stockData['item_id']] : ''; ?></td>
                                <td><?php echo isset($stockData['item_count']) ? $stockData['item_count'] : ''; ?></td>
                            </tr>
                    <?php }
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>
<script>
    $(document).ready(function() {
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
            "lengthMenu": [25, 50, 75, 100],
            "pageLength": 25
        });
    });

    $("#searchdate").click(function() {
        var url = "<?php echo $domainUrl . 'stock-maintanance/index'; ?>";
console.log('url==',url);
                // var url = $('.datepick').attr('data-url');
                var itemId = $('.itemId').val();
                // url: url + 'index',
                location.href = url + '?itemId=' + itemId;



            });
</script>