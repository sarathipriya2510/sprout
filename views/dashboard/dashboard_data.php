<?php

use yii\helpers\Url;
use app\models\Transaction;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use kartik\select2\Select2;
use kartik\builder\FormGrid;
use kartik\builder\Form;
use app\models\Renewal;

// pr($profitofyear);
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link href="https://fonts.googleapis.com/css?family=Quicksand:400,500,600,700&display=swap" rel="stylesheet">
<link href='<?php echo $domainUrl . 'web/lib/css/plugins.css' ?>' rel="stylesheet">
<link href="<?php echo $domainUrl . 'web/lib/css/loader.css' ?>" rel="stylesheet" type="text/css" />
<link href='<?php echo $domainUrl . 'web/lib/plugins/apex/apexcharts.css' ?>' type="text/css" rel="stylesheet">
<link href='<?php echo $domainUrl . 'web/lib/css/dashboard/dash_1.css' ?>' type="text/css" rel="stylesheet">
<link href='<?php echo $domainUrl . 'web/lib/css/dashboard/dash_2.css' ?>' type="text/css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

<?php
$academicYearId = isset($academicYearId) ? $academicYearId : '';
$academicYearsList= isset($academicYearsList)?$academicYearsList:[];
?>

<!-- Include Chart.js and Chart.js DataLabels plugin -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
  .drop {
    width: 100%;
  }
</style>

<style>
  /* body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
            min-height: 100vh;
        } */

  .dashboard {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    /* 3 cards per row */
    gap: 20px;
    padding: 20px;
    width: 90%;
    max-width: 1200px;
  }

  .card {
    background: linear-gradient(135deg, #75004d, #ff0080);
    color: white;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    padding: 20px;
    height: 88px;
    position: relative;
    overflow: hidden;
    width: 203px;
  }

  .card h3 {
    margin: 0;
    font-size: 14px;
    opacity: 0.8;
    color: #fff !important;
  }

  .card h1 {
    margin: 10px 0;
    font-size: 24px;
    color: #fff !important;
  }

  .progress-bar {
    width: 100%;
    height: 8px;
    background: rgba(255, 255, 255, 0.3);
    border-radius: 4px;
    overflow: hidden;
    display: none;
  }

  .progress {
    height: 100%;
    border-radius: 4px;
  }

  .percentage {
    display: flex;
    align-items: center;
    position: absolute;
    right: 20px;
    top: 20px;
  }

  .percentage span {
    font-size: 14px;
    font-weight: bold;
    margin-right: 5px;
  }

  .percentage span:nth-child(2) {
    font-size: 16px;
    color: #4dd0e1;
  }

  .icon {
    font-size: 33px;
    position: absolute;
    right: 0px;
    bottom: 4px;
    opacity: 0.1;
  }

  /* Unique styles for each card */
  .card:nth-child(1) {
    background: linear-gradient(135deg, #75004d, #ff0080);
  }

  .card:nth-child(2) {
    background: linear-gradient(135deg, #2c3e50, #4ca1af);
  }

  .card:nth-child(3) {
    background: linear-gradient(135deg, #11998e, #38ef7d);
  }

  .card:nth-child(4) {
    background: linear-gradient(135deg, #d58512, #f39c12);
  }

  .card:nth-child(5) {
    background: linear-gradient(135deg, #1d4350, #a43931);
  }

  .card:nth-child(6) {
    background: linear-gradient(135deg, #ff512f, #dd2476);
  }

  .card:nth-child(7) {
    background: linear-gradient(135deg, #654ea3, #eaafc8);
  }

  .card:nth-child(8) {
    background: linear-gradient(135deg, #2980b9, #6dd5fa);
  }

  .card:nth-child(9) {
    background: linear-gradient(135deg, #00b09b, #96c93d);
  }

  .card:nth-child(10) {
    background: linear-gradient(135deg, #f46b45, #eea849);
  }

  .card:nth-child(11) {
    background: linear-gradient(135deg, #fc4a1a, #f7b733);
  }

  .card:nth-child(12) {
    background: linear-gradient(135deg, #0052d4, #4364f7);
  }

  .card:nth-child(13) {
    background: linear-gradient(135deg, #ff7e5f, #feb47b);
  }

  .card:nth-child(14) {
    background: linear-gradient(135deg, #00c6ff, #0072ff);
  }

  .card:nth-child(15) {
    background: linear-gradient(135deg, #7b4397, #dc2430);
  }

  .card:nth-child(16) {
    background: linear-gradient(135deg, #43cea2, #185a9d);
  }

  .card:nth-child(17) {
    background: linear-gradient(135deg, #ff9a9e, #fad0c4);
  }


        /* table */
        /* body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 20px;
        } */

        h2 {
            text-align: center;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            border-radius: 8px;
            overflow: hidden;
            animation: fadeIn 1s ease-in-out;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
            font-size: 13px;
        }

        th {
            background-color: #007bff;
            color: white;
            text-transform: uppercase;
        }

        /* Alternate row colors */
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        /* Hover effect */
        tr:hover {
            background-color: #d4edda;
            transform: scale(1.02);
            transition: all 0.3s ease-in-out;
        }

        /* Animation for rows appearing */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Individual row animation */
        tr {
            animation: fadeIn 0.5s ease-in-out;
        }

</style>


<style>
  /* This CSS creates the design from your target screenshot */
  .dashboard-index {
    padding: 20px 15px;
    /* Add some padding */
  }

  /* --- THIS IS THE KEY CHANGE --- */
  body {
    background-color: #f5f5fa;
    /* The light purplish-grey from your target image */
  }



  .dashboard-widget {
    background-color: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    color: #555;
  }

  .widget-text .widget-value {
    font-size: 25px;
    font-weight: 600;
    color: #333;
  }

  .widget-text .widget-title {
    font-size: 14px;
    color: #832e3a;
    font-weight: bold;
    margin-top: -5px;
  }

  .widget-icon {
    font-size: 17px;
    padding: 15px;
    border-radius: 8px;
    color: #fff;
  }

  /* Icon colors from screenshot */
  .icon-green {
    background-color: #7ED5A3;
  }

  .icon-blue {
    background-color: #465A88;
  }

  .icon-green-faded .fa-university {
    color: #E74C3C !important;
  }

  .icon-box-blue {
    background-color: #465A88;
  }

  .dashboard-panel {
    background-color: #fff;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    min-height: 380px;
  }

  .panel-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
  }

  .panel-header h4 {
    margin: 0;
    font-weight: 600;
    color: #333;
  }

  .school-list-item {
    display: flex;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #f0f0f0;
  }

  .school-list-item:last-child {
    border-bottom: none;
  }

  .school-logo {
    width: 40px;
    height: 40px;
    border-radius: 5px;
    margin-right: 15px;
    object-fit: contain;
    background-color: #f8f9fa;
  }

  .school-info {
    flex-grow: 1;
  }

  .school-info .school-name {
    font-weight: 600;
    color: #333;
  }

  .school-admin {
    color: #888;
    font-size: 14px;
    text-align: right;
    min-width: 80px;
  }

  /* LATEST TRANSACTION */
/* Card Container - responsive grid layout */
.card-container {
  display: flex;
  flex-wrap: wrap;
  gap: 24px;
  justify-content: center;
  padding: 20px;
  box-sizing: border-box;
}

/* Individual Card */
.card {
  background: #ffffff;
  border-radius: 12px;
  padding: 24px;
  width: 100%;
  max-width: 550px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
  flex: 1 1 45%;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
  transform: translateY(-4px);
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
}

/* Card Header */
.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 18px;
}

.card-header h2 {
  font-size: 22px;
  font-weight: 700;
  margin: 0;
  color: #0f172a;
}







</style>

<div class="main-container" id="container" style="background-color: #f2edf3;">
<br>
  <h2 style="font-weight: 700;">Analytics Dashboard</h2>




  <div class="row layout-top-spacing">


    <div class="row">
    <div class="col-lg-3 col-md-6">
      <div class="dashboard-widget">
        <div class="widget-text">

          <div class="widget-title">INCOME THIS MONTH</div>
          <div class="widget-value"><?= $getincomeThisMonth ?></div>
        </div>
        <div class="widget-icon icon-box-blue">
          <i class="fas fa-chart-line"></i>
        </div>
      </div>
    </div>


    <div class="col-lg-3 col-md-6">
      <div class="dashboard-widget">
        <div class="widget-text">

          <div class="widget-title">EXPENSE THIS MONTH</div>
          <div class="widget-value"><?= $getexpenseThisMonth ?></div>
        </div>
        <div class="widget-icon icon-box-blue">
          <i class="fas fa-arrow-down"></i>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6">
      <div class="dashboard-widget">
        <div class="widget-text">

          <div class="widget-title">INCOME<?php echo '( ' . $academicYear . ' )' ?></div>
          <div class="widget-value"><?= $getincomeThisYear ?></div>
        </div>
        <div class="widget-icon icon-box-blue">
          <i class="fas fa-money-bill-wave"></i>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6">
      <div class="dashboard-widget">
        <div class="widget-text">

          <div class="widget-title">EXPENSE <?php echo '( ' . $academicYear . ' )' ?></div>
          <div class="widget-value"><?= $getexpenseThisYear ?></div>
        </div>
        <div class="widget-icon icon-box-blue">
          <i class="fas fa-money-bill-wave-alt"></i>
        </div>
      </div>
    </div>

  </div>

  <div class="row">
    <div class="col-lg-3 col-md-6">
      <div class="dashboard-widget">
        <div class="widget-text">

        <?php if($profitofyear  >0){?>
          <div class="widget-title">PROFIT THIS YEAR</div>
          <?php }else if($profitofyear  < 0){?>
            <div class="widget-title">LOSS THIS YEAR</div>
            <?php }else{?>
                <div class="widget-title">NO PROFIT / NO LOSS</div>
                <?php }?>
          <div class="widget-value"><?php 
        
          echo $profitOrLossThisYear ?></div>
        </div>
        <div class="widget-icon icon-box-blue">
          <i class="fas fa-chart-area"></i>
        </div>
      </div>
    </div>


  
    <div class="col-lg-3 col-md-6">
      <div class="dashboard-widget">
        <div class="widget-text">

          <div class="widget-title">ACTIVE STUDENTS</div>
          <div class="widget-value"><?= $getActiveStudentsCount ?></div>
        </div>
        <div class="widget-icon icon-box-blue">
          <i class="fas fa-user-check"></i>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6">
      <div class="dashboard-widget">
        <div class="widget-text">

          <div class="widget-title">INACTIVE STUDENTS</div>
          <div class="widget-value"><?= $getInactiveStudentsCount ?></div>
        </div>
        <div class="widget-icon icon-box-blue">
          <i class="fas fa-user-times"></i>
        </div>
      </div>
    </div>
    
  </div>

      
<br>
    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
      <div class="widget widget-chart-three">
        <div class="widget-heading">
          <h5 class="">Income & Expense Details</h5>
        </div>
        <div class="widget-content">
          <div id="uniqueVisits"></div>
        </div>
      </div>
    </div>


    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
      <div class="widget widget-chart-three">
        <div class="widget-heading">
          <h5 class="">Overall Students Count</h5>
        </div>
        <div class="widget-content">
          <div>
            <canvas id="gradeBarChart" width="400" height="130"></canvas>
          </div>
        </div>
      </div>
    </div>


    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
      <div class="widget widget-chart-three">
        <div class="widget-heading">
          <h5 class="">New Admission Students Count</h5>
        </div>
        <div class="widget-content">
          <canvas id="admissionsLineChart" width="400" height="130"></canvas>
        </div>
      </div>
    </div>

    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
      <div class="widget widget-chart-three">
        <div class="widget-heading">
          <h5 class="">Academic Year wise Students Growth</h5>
        </div>
        <div class="widget-content">
          <canvas id="studentsLineChart"></canvas>
        </div>
      </div>
    </div>

    <div class="col-xl-12 col-lg-4 col-md-12 col-sm-12 col-12 layout-spacing">
      <div class="widget-one widget">
        <div class="widget-heading">
          <h5 class="">Invoice</h5>
          <div class="col-md-4">
            <?php
            echo FormGrid::widget([
              'formName' => 'transaction',
              'rows' => [
                [
                  'attributes' => [

                    'className' => [
                      'type' => Form::INPUT_DROPDOWN_LIST,
                      'items' => $classNameList,
                      'options' => ['prompt' => 'All', 'class' => ' from-control type'],
                      'value' => $classId,
                      'labelOptions' => ['class' => 'form control-label', 'style' => 'color:red;font-size:12px;'],
                    ],

                  ],

                ],

              ]
            ]);
            ?>
          </div>
          <div class="col-md-4">
          <?php
                        echo FormGrid::widget([
                            'formName' => 'AcademicYear',
                            'rows' => [
                                [
                                    'attributes' => [

                                        'academicYear' => [
                                            'type' => Form::INPUT_DROPDOWN_LIST,
                                            'items' =>$academicYearsList,
                                            'options' => ['prompt' => 'Select Academic Year', 'class' => ' from-control type'],
                                             'id'=>'academic-year-dropdown',
                                              'labelOptions' => ['class' => 'form control-label', 'style' => 'color:red;font-size:12px;'],
                                        ],

                                    ],

                                ],

                            ]
                        ]);
                        ?>
          </div>
        </div>
        <div class="widget-content">
          <div id="chart-2"></div>
        </div>
      </div>
    </div>

    <div class="col-xl-12 col-lg-4 col-md-12 col-sm-12 col-12 layout-spacing">
      <div class="widget-one widget">
        <div class="widget-heading">
          <h5 class="">Loan Details</h5>
          <div class="col-md-4">
            <?php
            echo FormGrid::widget([
              'formName' => 'transaction',
              'rows' => [
                [
                  'attributes' => [

                    'partynames' => [
                      'type' => Form::INPUT_DROPDOWN_LIST,
                      'items' => $partyNameList,
                      'options' => ['prompt' => 'All', 'class' => ' from-control type'],
                      'value' => $partyId,
                      'labelOptions' => ['class' => 'form control-label', 'style' => 'color:red;font-size:12px;'],
                    ],

                  ],

                ],

              ]
            ]);
            ?>
          </div>
        </div>
        <div class="widget-content">
          <div id="chart-3"></div>
        </div>
      </div>
    </div>

    <div class="col-xl-12 col-lg-4 col-md-12 col-sm-12 col-12 layout-spacing">
      <div class="widget-one widget">
        <div class="widget-heading">
          <h5 class="">Capital Transaction</h5>
          <div class="col-md-4">
            <?php
            echo FormGrid::widget([
              'formName' => 'transaction',
              'rows' => [
                [
                  'attributes' => [

                    'partyname' => [
                      'type' => Form::INPUT_DROPDOWN_LIST,
                      'items' => $partyNameList,
                      'options' => ['prompt' => 'All', 'class' => ' from-control type'],
                      'value' => $partyId,
                      'labelOptions' => ['class' => 'form control-label', 'style' => 'color:red;font-size:12px;'],
                    ],

                  ],

                ],

              ]
            ]);
            ?>
          </div>
        </div>
        <div class="widget-content">
          <div id="chart-4"></div>
        </div>
      </div>
    </div>


    <div class="col-xl-12 col-lg-4 col-md-12 col-sm-12 col-12 layout-spacing">
      <div class="widget-one widget">
        <div class="widget-heading">
          <h5 class="">Reference Type Details</h5>
        </div>
        <div class="widget-content">
          <div id="chart-5"></div>
        </div>
      </div>
    </div>


    <div class="col-xl-12 col-lg-4 col-md-12 col-sm-12 col-12 layout-spacing">
      <div class="widget widget-one_hybrid widget-followers">
        <div class="widget-heading">
          <div class="w-title">
            <div class="w-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-link">
                <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
              </svg>
            </div>
            <div class="">
              <p class="w-value"></p>
              <h5 class="">Others</h5>

            </div>
          </div>
        </div>
        <div class="widget-content">
          <div class="w-chart">
            <div id="hybrid_followers3"></div>
          </div>
        </div>
      </div>
    </div>


    <div class="col-xl-12 col-lg-4 col-md-12 col-sm-12 col-12 layout-spacing">
      <div class="widget widget-one_hybrid widget-referral">
        <div class="widget-heading">
          <div class="w-title">
            <div class="w-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-message-circle">
                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
              </svg>
            </div>
            <div class="">
              <p class="w-value"><?php echo number_format($overallInternalExpense, 2, '.', ','); ?></p>
              <h5 class="">Internal Expense</h5>

            </div>
            
          </div>
        </div>
        <div class="widget-content">
          <div class="w-chart">
            <div id="hybrid_followers1"></div>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/libs/jquery-3.1.1.min.js' ?>" type="text/javascript"></script>
<script src="<?php echo $domainUrl . 'web/lib/bootstrap/js/popper.min.js' ?>" type="text/javascript"></script>
<script src="<?php echo $domainUrl . 'web/lib/plugins/perfect-scrollbar/perfect-scrollbar.min.js' ?>" type="text/javascript"></script>
<script src="<?php echo $domainUrl . 'web/lib/js/app.js' ?>" type="text/javascript"></script>
<script src="<?php //echo $domainUrl.'web/lib/js/custom.js'
              ?>" type="text/javascript"></script>
<script src="<?php echo $domainUrl . 'web/lib/plugins/apex/apexcharts.min.js' ?>" type="text/javascript"></script>
<?php
$academicYearId = isset($academicYearId) ? $academicYearId : '';
?>

<?php

$js = <<< JS
$(document).ready(function(){
  var d_1C_3;

                    $.ajax({
                        url: 'dashboard-api/monthwise-income-expense',
                type: 'GET',
                success: function (response) {
                  // console.log('responsed',response);
                  var graphData = JSON.parse(response, (key, value) =>
  typeof value === "number" ? Math.round(value * 100) / 100 : value
);
                    // var graphData= JSON.parse(response);
                    var income=graphData[0];
                    var expense=graphData[1];
                    // console.log('graphDatad',graphData);
 d_1C_3 = new ApexCharts(
      document.querySelector("#uniqueVisits"),{
        chart: {
        height: 350,
        type: 'bar',
        toolbar: {
          show: false,
        },
    
        dropShadow: {
            enabled: true,
            top: 1,
            left: 1,
            blur: 1,
            color: '#515365',
            opacity: 0.3,
        }
    },
    colors: ['#5c1ac3', '#ffbb44'],
    plotOptions: {
        bar: {
            horizontal: false,
            columnWidth: '55%',
            endingShape: 'rounded'  
        },
    },
    dataLabels: {
        enabled: false
    },
    colors: ['#5c1ac3', '#d6b007'],
    
    legend: {
          position: 'bottom',
          horizontalAlign: 'center',
          fontSize: '14px',
          markers: {
            width: 10,
            height: 10,
          },
          itemMargin: {
            horizontal: 0,
            vertical: 8
          }
    },
    grid: {
      borderColor: '#191e3a',
    },
    stroke: {
        show: true,
        width: 2,
        colors: ['transparent']
    },
    series: [{
        name: 'Income',
        data: [income['Jan'],income['Feb'],income['Mar'],income['Apr'],income['May'],income['Jun'],income['Jul'],income['Aug'],income['Sep'],income['Oct'],income['Nov'],
        income['Dec']]
    }, {
      name: 'Expense',
      data: [expense['Jan'],expense['Feb'],expense['Mar'],expense['Apr'],expense['May'],expense['Jun'],expense['Jul'],expense['Aug'],expense['Sep'],expense['Oct'],expense['Nov'],
      expense['Dec']]
    }],

    xaxis: {
        categories: ['Jan', 'Feb', 'Mar','Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
    },

    fill: {
      type: 'gradient',
      gradient: {
        shade: 'light',
        type: 'vertical',
        shadeIntensity: 0.3,
        inverseColors: false,
        opacityFrom: 1,
        opacityTo: 0.8,
        stops: [0, 100]
      }
    },

    tooltip: {
      theme: 'dark',
        y: {
            formatter: function (val) {
                return val
            }
        }
    }
    });
    d_1C_3.render();
                }
});
});

JS;
$this->registerJs($js);
?>

<?php

$js = <<< JS
$(document).ready(function(){
var d_1C_3;
var d_2C_3;
var d_3C_3;
var classId = $("#transaction-classname").val();
var feesType = $("#transaction-feesType").val();
                $.ajax({
                    url: 'dashboard-api/get-invoice-details',
           
            data: {'classId':classId,'feesType':feesType},
            type: 'GET',
            success: function (response) {
                var graphData= JSON.parse(response);
                var totalInvoiceAmount=graphData[0];
                var finalPaidAmount=graphData[1];
                var balanceAmount=graphData[2];
               
                d_1C_3 = new ApexCharts(
      document.querySelector("#chart-2"),{
        chart: {
          type: 'donut',
          width: 380
      },
      colors: ['#5c1ac3', '#e2a03f', '#e7515a'],
      dataLabels: {
        enabled: false
      },
      legend: {
          position: 'bottom',
          horizontalAlign: 'center',
          fontSize: '14px',
          markers: {
            width: 10,
            height: 10,
          },
          itemMargin: {
            horizontal: 0,
            vertical: 8
          }
      },
      plotOptions: {
        pie: {
          donut: {
            size: '65%',
            background: 'transparent',
            labels: {
              show: true,
              name: {
                show: true,
                fontSize: '29px',
                fontFamily: 'Nunito, sans-serif',
                color: undefined,
                offsetY: -10
              },
              value: {
                show: true,
                fontSize: '26px',
                fontFamily: 'Nunito, sans-serif',
                color: '#bfc9d4',
                offsetY: 16,
                formatter: function (val) {
                  return val
                }
              },
              total: {
                show: true,
                showAlways: true,
                label: 'Total',
                color: '#888ea8',
                formatter: function (w) {
                  return w.globals.seriesTotals.reduce( function(a, b) {
                    return a + b
                  }, 0)
                }
              }
            }
          }
        }
      },
      stroke: {
        show: true,
        width: 25,
        colors: '#FFFFFF'
      },
      series: [totalInvoiceAmount, finalPaidAmount, balanceAmount],
      labels: ['Total Invoice', 'Paid', 'Balance'],
      responsive: [{
          breakpoint: 1599,
          options: {
              chart: {
                  width: '350px',
                  height: '400px'
              },
              legend: {
                  position: 'bottom'
              }
          },

          breakpoint: 1439,
          options: {
              chart: {
                  width: '250px',
                  height: '390px'
              },
              legend: {
                  position: 'bottom'
              },
              plotOptions: {
                pie: {
                  donut: {
                    size: '65%',
                  }
                }
              }
          },
      }]
    });
d_1C_3.render();
            }
});

$('#transaction-feestype').on('change', function() {
    d_1C_3.destroy();
    var classId = $("#transaction-classname").val();
var feesType = $("#transaction-feestype").val();
                $.ajax({
                    url: 'dashboard-api/get-invoice-details',
           
            data: {'classId':classId,'feesType':feesType},
            type: 'GET',
            success: function (response) {
                var graphData= JSON.parse(response);
                var totalInvoiceAmount=graphData[0];
                var finalPaidAmount=graphData[1];
                var balanceAmount=graphData[2];
               
                d_2C_3 = new ApexCharts(
      document.querySelector("#chart-2"),{
        chart: {
          type: 'donut',
          width: 380
      },
      colors: ['#5c1ac3', '#e2a03f', '#e7515a'],
      dataLabels: {
        enabled: false
      },
      legend: {
          position: 'bottom',
          horizontalAlign: 'center',
          fontSize: '14px',
          markers: {
            width: 10,
            height: 10,
          },
          itemMargin: {
            horizontal: 0,
            vertical: 8
          }
      },
      plotOptions: {
        pie: {
          donut: {
            size: '65%',
            background: 'transparent',
            labels: {
              show: true,
              name: {
                show: true,
                fontSize: '29px',
                fontFamily: 'Nunito, sans-serif',
                color: undefined,
                offsetY: -10
              },
              value: {
                show: true,
                fontSize: '26px',
                fontFamily: 'Nunito, sans-serif',
                color: '#bfc9d4',
                offsetY: 16,
                formatter: function (val) {
                  return val
                }
              },
              total: {
                show: true,
                showAlways: true,
                label: 'Total',
                color: '#888ea8',
                formatter: function (w) {
                  return w.globals.seriesTotals.reduce( function(a, b) {
                    return a + b
                  }, 0)
                }
              }
            }
          }
        }
      },
      stroke: {
        show: true,
        width: 25,
        colors: '#FFFFFF'
      },
      series: [totalInvoiceAmount, finalPaidAmount, balanceAmount],
      labels: ['Total Invoice', 'Paid', 'Balance'],
      responsive: [{
          breakpoint: 1599,
          options: {
              chart: {
                  width: '350px',
                  height: '400px'
              },
              legend: {
                  position: 'bottom'
              }
          },

          breakpoint: 1439,
          options: {
              chart: {
                  width: '250px',
                  height: '390px'
              },
              legend: {
                  position: 'bottom'
              },
              plotOptions: {
                pie: {
                  donut: {
                    size: '65%',
                  }
                }
              }
          },
      }]
    });
d_2C_3.render();
            }
});
});

$('#transaction-classname').on('change', function() {
    d_1C_3.destroy();
    // d_2C_3.destroy();
    var classId = $("#transaction-classname").val();
var feesType = $("#transaction-feestype").val();
                $.ajax({
                    url: 'dashboard-api/get-invoice-details',
           
            data: {'classId':classId,'feesType':feesType},
            type: 'GET',
            success: function (response) {
                var graphData= JSON.parse(response);
                var totalInvoiceAmount=graphData[0];
                var finalPaidAmount=graphData[1];
                var balanceAmount=graphData[2];
               
                d_3C_3 = new ApexCharts(
      document.querySelector("#chart-2"),{
        chart: {
          type: 'donut',
          width: 380
      },
      colors: ['#5c1ac3', '#e2a03f', '#e7515a'],
      dataLabels: {
        enabled: false
      },
      legend: {
          position: 'bottom',
          horizontalAlign: 'center',
          fontSize: '14px',
          markers: {
            width: 10,
            height: 10,
          },
          itemMargin: {
            horizontal: 0,
            vertical: 8
          }
      },
      plotOptions: {
        pie: {
          donut: {
            size: '65%',
            background: 'transparent',
            labels: {
              show: true,
              name: {
                show: true,
                fontSize: '29px',
                fontFamily: 'Nunito, sans-serif',
                color: undefined,
                offsetY: -10
              },
              value: {
                show: true,
                fontSize: '26px',
                fontFamily: 'Nunito, sans-serif',
                color: '#bfc9d4',
                offsetY: 16,
                formatter: function (val) {
                  return val
                }
              },
              total: {
                show: true,
                showAlways: true,
                label: 'Total',
                color: '#888ea8',
                formatter: function (w) {
                  return w.globals.seriesTotals.reduce( function(a, b) {
                    return a + b
                  }, 0)
                }
              }
            }
          }
        }
      },
      stroke: {
        show: true,
        width: 25,
        colors: '#FFFFFF'
      },
      series: [totalInvoiceAmount, finalPaidAmount, balanceAmount],
      labels: ['Total Invoice', 'Paid', 'Balance'],
      responsive: [{
          breakpoint: 1599,
          options: {
              chart: {
                  width: '350px',
                  height: '400px'
              },
              legend: {
                  position: 'bottom'
              }
          },

          breakpoint: 1439,
          options: {
              chart: {
                  width: '250px',
                  height: '390px'
              },
              legend: {
                  position: 'bottom'
              },
              plotOptions: {
                pie: {
                  donut: {
                    size: '65%',
                  }
                }
              }
          },
      }]
    });
d_3C_3.render();
            }
});
});

});
JS;
$this->registerJs($js);
?>

<?php

$js = <<< JS
$(document).ready(function(){
                $.ajax({
                    url: 'dashboard-api/get-source-details',
            type: 'GET',
            success: function (response) {
                var graphData= JSON.parse(response);
                console.log('graphData',graphData);
Morris.Bar({
        element: 'chart-5',
       data:graphData,
 xkey:'referenceType',
 ykeys:['count'],
  
 labels:[ 'Total Count'],
  barColors: ['rgb(0, 0, 153)'],    
 hideHover:'auto',

    }); 
            }
});

$('#transaction-studentname').on('change', function() {
var studentName = $("#transaction-studentname").val();
$('#chart-5').empty();
                $.ajax({
                    url: 'dashboard-api/get-student-fees-details',
           
            data: {'studentName':studentName},
            type: 'GET',
            success: function (response) {
                var graphData= JSON.parse(response);
                Morris.Bar({
        element: 'chart-5',
       data:graphData,
 xkey:'studentName',
 ykeys:['amount'],
  
 labels:[ 'Total Amount'],
  barColors: ['rgb(0, 0, 153)'],    
        
    
 hideHover:'auto',

    }); 
            }
});
});
});
JS;
$this->registerJs($js);
?>
<?php

$js = <<< JS
$(document).ready(function(){
var d_1C_3;
var d_2C_3;
var partyId = $("#transaction-partynames").val();
                $.ajax({
                    url: 'dashboard-api/get-loan-details',
                    data: {'partyId':partyId},
            type: 'GET',
            success: function (response) {
                var graphData= JSON.parse(response);
                var totalLoanAmount=graphData[0];
                var repaymentAmount=graphData[1];
                var balanceAmount=graphData[2];
            
d_1C_3 = new ApexCharts(
  document.querySelector("#chart-3"),{
    chart: {
      type: 'donut',
      width: 380
  },
  colors: ['#800000','#dfff00', '#008080'],
  dataLabels: {
    enabled: false
  },
  legend: {
      position: 'bottom',
      horizontalAlign: 'center',
      fontSize: '14px',
      markers: {
        width: 10,
        height: 10,
      },
      itemMargin: {
        horizontal: 0,
        vertical: 8
      }
  },
  plotOptions: {
    pie: {
      donut: {
        size: '65%',
        background: 'transparent',
        labels: {
          show: true,
          name: {
            show: true,
            fontSize: '29px',
            fontFamily: 'Nunito, sans-serif',
            color: undefined,
            offsetY: -10
          },
          value: {
            show: true,
            fontSize: '26px',
            fontFamily: 'Nunito, sans-serif',
            color: '#bfc9d4',
            offsetY: 16,
            formatter: function (val) {
              return val
            }
          },
          total: {
            show: true,
            showAlways: true,
            label: 'Total',
            color: '#888ea8',
            formatter: function (w) {
              return w.globals.seriesTotals.reduce( function(a, b) {
                return a + b
              }, 0)
            }
          }
        }
      }
    }
  },
  stroke: {
    show: true,
    width: 25,
    colors: '#FFFFFF'
  },
  series: [totalLoanAmount, repaymentAmount, balanceAmount],
  labels: ['Loan Amount', 'Repayment', 'Balance'],
  responsive: [{
      breakpoint: 1599,
      options: {
          chart: {
              width: '350px',
              height: '400px'
          },
          legend: {
              position: 'bottom'
          }
      },

      breakpoint: 1439,
      options: {
          chart: {
              width: '250px',
              height: '390px'
          },
          legend: {
              position: 'bottom'
          },
          plotOptions: {
            pie: {
              donut: {
                size: '65%',
              }
            }
          }
      },
  }]
});
d_1C_3.render();
            }
});


$('#transaction-partynames').on('change', function() {
d_1C_3.destroy();
var partyId = $("#transaction-partynames").val();
                $.ajax({
                    url: 'dashboard-api/get-loan-details',
                    data: {'partyId':partyId},
            type: 'GET',
            success: function (response) {
                var graphData= JSON.parse(response);
                var totalLoanAmount=graphData[0];
                var repaymentAmount=graphData[1];
                var balanceAmount=graphData[2];
            
d_2C_3 = new ApexCharts(
  document.querySelector("#chart-3"),{
    chart: {
      type: 'donut',
      width: 380
  },
  colors: ['#800000','#dfff00', '#008080'],
  dataLabels: {
    enabled: false
  },
  legend: {
      position: 'bottom',
      horizontalAlign: 'center',
      fontSize: '14px',
      markers: {
        width: 10,
        height: 10,
      },
      itemMargin: {
        horizontal: 0,
        vertical: 8
      }
  },
  plotOptions: {
    pie: {
      donut: {
        size: '65%',
        background: 'transparent',
        labels: {
          show: true,
          name: {
            show: true,
            fontSize: '29px',
            fontFamily: 'Nunito, sans-serif',
            color: undefined,
            offsetY: -10
          },
          value: {
            show: true,
            fontSize: '26px',
            fontFamily: 'Nunito, sans-serif',
            color: '#bfc9d4',
            offsetY: 16,
            formatter: function (val) {
              return val
            }
          },
          total: {
            show: true,
            showAlways: true,
            label: 'Total',
            color: '#888ea8',
            formatter: function (w) {
              return w.globals.seriesTotals.reduce( function(a, b) {
                return a + b
              }, 0)
            }
          }
        }
      }
    }
  },
  stroke: {
    show: true,
    width: 25,
    colors: '#FFFFFF'
  },
  series: [totalLoanAmount, repaymentAmount, balanceAmount],
  labels: ['Loan Amount', 'Repayment', 'Balance'],
  responsive: [{
      breakpoint: 1599,
      options: {
          chart: {
              width: '350px',
              height: '400px'
          },
          legend: {
              position: 'bottom'
          }
      },

      breakpoint: 1439,
      options: {
          chart: {
              width: '250px',
              height: '390px'
          },
          legend: {
              position: 'bottom'
          },
          plotOptions: {
            pie: {
              donut: {
                size: '65%',
              }
            }
          }
      },
  }]
});
d_2C_3.render();
            }
});
});
});
JS;
$this->registerJs($js);
?>

<?php

$js = <<< JS
$(document).ready(function(){
var d_1C_3;
var d_2C_3;
var partyId = $("#transaction-partyname").val();
                $.ajax({
                    url: 'dashboard-api/get-capital-amount',
                    data: {'partyId':partyId},
            type: 'GET',
            success: function (response) {
                var graphData= JSON.parse(response);
                var totalCapitalAmount=graphData[0];
                var withdrawAmount=graphData[1];
                var balanceAmount=graphData[2];
            
d_1C_3 = new ApexCharts(
  document.querySelector("#chart-4"),{
    chart: {
      type: 'donut',
      width: 380
  },
  colors: ['#008000','#800080', '#FF007F'],
  dataLabels: {
    enabled: false
  },
  legend: {
      position: 'bottom',
      horizontalAlign: 'center',
      fontSize: '14px',
      markers: {
        width: 10,
        height: 10,
      },
      itemMargin: {
        horizontal: 0,
        vertical: 8
      }
  },
  plotOptions: {
    pie: {
      donut: {
        size: '65%',
        background: 'transparent',
        labels: {
          show: true,
          name: {
            show: true,
            fontSize: '29px',
            fontFamily: 'Nunito, sans-serif',
            color: undefined,
            offsetY: -10
          },
          value: {
            show: true,
            fontSize: '26px',
            fontFamily: 'Nunito, sans-serif',
            color: '#bfc9d4',
            offsetY: 16,
            formatter: function (val) {
              return val
            }
          },
          total: {
            show: true,
            showAlways: true,
            label: 'Total',
            color: '#888ea8',
            formatter: function (w) {
              return w.globals.seriesTotals.reduce( function(a, b) {
                return a + b
              }, 0)
            }
          }
        }
      }
    }
  },
  stroke: {
    show: true,
    width: 25,
    colors: '#FFFFFF'
  },
  series: [totalCapitalAmount, withdrawAmount, balanceAmount],
  labels: ['Capital Amount', 'Withdraw', 'Balance'],
  responsive: [{
      breakpoint: 1599,
      options: {
          chart: {
              width: '350px',
              height: '400px'
          },
          legend: {
              position: 'bottom'
          }
      },

      breakpoint: 1439,
      options: {
          chart: {
              width: '250px',
              height: '390px'
          },
          legend: {
              position: 'bottom'
          },
          plotOptions: {
            pie: {
              donut: {
                size: '65%',
              }
            }
          }
      },
  }]
});
d_1C_3.render();
            }
});

$('#transaction-partyname').on('change', function() {
  d_1C_3.destroy();
  var partyId = $("#transaction-partyname").val();
                $.ajax({
                    url: 'dashboard-api/get-capital-amount',
                    data: {'partyId':partyId},
            type: 'GET',
            success: function (response) {
                var graphData= JSON.parse(response);
                var totalCapitalAmount=graphData[0];
                var withdrawAmount=graphData[1];
                var balanceAmount=graphData[2];
            
d_2C_3 = new ApexCharts(
  document.querySelector("#chart-4"),{
    chart: {
      type: 'donut',
      width: 380
  },
  colors: ['#008000','#800080', '#FF007F'],
  dataLabels: {
    enabled: false
  },
  legend: {
      position: 'bottom',
      horizontalAlign: 'center',
      fontSize: '14px',
      markers: {
        width: 10,
        height: 10,
      },
      itemMargin: {
        horizontal: 0,
        vertical: 8
      }
  },
  plotOptions: {
    pie: {
      donut: {
        size: '65%',
        background: 'transparent',
        labels: {
          show: true,
          name: {
            show: true,
            fontSize: '29px',
            fontFamily: 'Nunito, sans-serif',
            color: undefined,
            offsetY: -10
          },
          value: {
            show: true,
            fontSize: '26px',
            fontFamily: 'Nunito, sans-serif',
            color: '#bfc9d4',
            offsetY: 16,
            formatter: function (val) {
              return val
            }
          },
          total: {
            show: true,
            showAlways: true,
            label: 'Total',
            color: '#888ea8',
            formatter: function (w) {
              return w.globals.seriesTotals.reduce( function(a, b) {
                return a + b
              }, 0)
            }
          }
        }
      }
    }
  },
  stroke: {
    show: true,
    width: 25,
    colors: '#FFFFFF'
  },
  series: [totalCapitalAmount, withdrawAmount, balanceAmount],
  labels: ['Capital Amount', 'Withdraw', 'Balance'],
  responsive: [{
      breakpoint: 1599,
      options: {
          chart: {
              width: '350px',
              height: '400px'
          },
          legend: {
              position: 'bottom'
          }
      },

      breakpoint: 1439,
      options: {
          chart: {
              width: '250px',
              height: '390px'
          },
          legend: {
              position: 'bottom'
          },
          plotOptions: {
            pie: {
              donut: {
                size: '65%',
              }
            }
          }
      },
  }]
});
d_2C_3.render();          }
});
});
});
JS;
$this->registerJs($js);
?>

<?php

$js = <<< JS
$(document).ready(function(){
var d_1C_3;
                $.ajax({
                    url: 'dashboard-api/get-other-transaction',

            type: 'GET',
            success: function (response) {
                var graphData= JSON.parse(response);
                var otherIncomeAmount=graphData[0];
                var otherExpenseAmount=graphData[1];

d_1C_3 = new ApexCharts(
  document.querySelector("#hybrid_followers3"),{
    chart: {
  id: 'sparkline1',
  type: 'area',
  height: 160,
  sparkline: {
    enabled: true
  },
},
stroke: {
    curve: 'smooth',
    width: 2,
},
series: [{
  name: 'Income',
  data: [otherIncomeAmount['Jan'], otherIncomeAmount['Feb'], otherIncomeAmount['Mar'], otherIncomeAmount['Apr'], otherIncomeAmount['May'], otherIncomeAmount['Jun'], otherIncomeAmount['Jul'], otherIncomeAmount['Aug'], otherIncomeAmount['Sep'], 
  otherIncomeAmount['Oct'], otherIncomeAmount['Nov'], otherIncomeAmount['Dec']]
},
{
name: 'Expense',
data: [otherExpenseAmount['Jan'], otherExpenseAmount['Feb'], otherExpenseAmount['Mar'], otherExpenseAmount['Apr'], otherExpenseAmount['May'], otherExpenseAmount['Jun'], otherExpenseAmount['Jul'], otherExpenseAmount['Aug'], otherExpenseAmount['Sep'], 
otherExpenseAmount['Oct'], otherExpenseAmount['Nov'], otherExpenseAmount['Dec']]
}],
labels: ['Jan', 'Feb', 'Mar','Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
yaxis: {
  min: 0
},
colors: ['#ffc107','#008000'],
tooltip: {
  x: {
    show: true,
  },
  theme: 'dark'
},
fill: {
  type:"gradient",
  gradient: {
      type: "vertical",
      shadeIntensity: 1,
      inverseColors: !1,
      opacityFrom: .30,
      opacityTo: .05,
      stops: [100, 100]
  }
}
});
d_1C_3.render();
            }
});
});
JS;
$this->registerJs($js);
?>

<?php

$js = <<< JS
$(document).ready(function(){
  var d_1C_3;
  var d_2C_3;
                    $.ajax({
                        url: 'dashboard-api/get-internal-expense',
            
                type: 'GET',
                success: function (response) {
                    var graphData= JSON.parse(response);
                    var internalExpenseAmount=graphData[0];
                
 d_1C_3 = new ApexCharts(
      document.querySelector("#hybrid_followers1"),{
        chart: {
      id: 'sparkline1',
      type: 'area',
      height: 160,
      sparkline: {
        enabled: true
      },
    },
    stroke: {
        curve: 'smooth',
        width: 2,
    },
    series: [{
      name: 'Internal Expense',
      data: [internalExpenseAmount['Jan'], internalExpenseAmount['Feb'], internalExpenseAmount['Mar'], internalExpenseAmount['Apr'], internalExpenseAmount['May'], internalExpenseAmount['Jun'], internalExpenseAmount['Jul'], internalExpenseAmount['Aug'], internalExpenseAmount['Sep'], 
      internalExpenseAmount['Oct'], internalExpenseAmount['Nov'], internalExpenseAmount['Dec']]
    }],
    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
    yaxis: {
      min: 0
    },
    colors: ['#e7515a'],
    tooltip: {
      x: {
        show: true,
      },
      theme: 'dark'
    },
    fill: {
      type:"gradient",
      gradient: {
          type: "vertical",
          shadeIntensity: 1,
          inverseColors: !1,
          opacityFrom: .30,
          opacityTo: .05,
          stops: [100, 100]
      }
    }
    });
    d_1C_3.render();
                }
});
});
JS;
$this->registerJs($js);
?>

<script>
  const gradeBarChartCtx = document.getElementById('gradeBarChart').getContext('2d');

  // Initialize the Bar Chart
  const gradeBarChart = new Chart(gradeBarChartCtx, {
    type: 'bar',
    data: {
      labels: [], // Labels will be dynamically updated
      datasets: [{
        label: 'Student Count', // Dataset label
        data: [], // Data will be dynamically updated
        backgroundColor: 'rgba(75, 192, 192, 0.2)', // Bar background color
        borderColor: 'rgba(75, 192, 192, 1)', // Bar border color
        borderWidth: 1 // Bar border width
      }]
    },
    options: {
      responsive: true,
      plugins: {
        // Enable the DataLabels plugin
        datalabels: {
          display: true, // Always display the labels
          anchor: 'end', // Align labels at the top of the bars
          align: 'top', // Place labels above the bars
          font: {
            size: 12, // Font size
            weight: 'bold' // Make font bold
          },
          color: 'black' // Label text color
        }
      },
      scales: {
        y: {
          beginAtZero: true // Y-axis starts from 0
        }
      }
    },
    plugins: [ChartDataLabels] // Register the DataLabels plugin
  });

  // Function to Fetch and Update Chart Data
  function updateGradeChart() {
    $.ajax({
      url: 'dashboard-api/overall-students-count', // Replace with your actual action URL
      type: 'GET',
      dataType: 'json',
      success: function(response) {
        gradeBarChart.data.labels = response.labels; // Update labels
        gradeBarChart.data.datasets[0].data = response.data; // Update data
        gradeBarChart.update(); // Refresh chart
      },
      error: function(xhr, status, error) {
        console.error('Error fetching chart data:', error);
      }
    });
  }

  // Call the function to fetch and render the chart data
  updateGradeChart();
</script>
<script>
  // Ensure the script runs after DOM content is fully loaded
  document.addEventListener('DOMContentLoaded', function() {
    const admissionsLineChartCtx = document.getElementById('admissionsLineChart').getContext('2d');

    // Initialize Chart.js for the line chart with the DataLabels plugin
    const admissionsLineChart = new Chart(admissionsLineChartCtx, {
      type: 'line',
      data: {
        labels: [], // Labels will be dynamically updated
        datasets: [{
          label: 'New Admissions Count', // Dataset label
          data: [], // Data will be dynamically updated
          backgroundColor: 'rgba(54, 162, 235, 0.2)', // Line fill color
          borderColor: 'rgba(54, 162, 235, 1)', // Line border color
          borderWidth: 2, // Line border width
          tension: 0.4, // Smooth curves
        }]
      },
      options: {
        responsive: true,
        plugins: {
          // Enable the DataLabels plugin
          datalabels: {
            display: true, // Always display the labels
            align: 'top', // Position the labels above the data points
            font: {
              weight: 'bold', // Make the font bold
              size: 12 // Font size
            },
            color: 'black', // Label text color
          }
        },
        scales: {
          y: {
            beginAtZero: true // Y-axis starts from 0
          }
        }
      },
      plugins: [ChartDataLabels] // Register the DataLabels plugin
    });

    // Function to Fetch and Update Chart Data
    function updateAdmissionsChart() {
      $.ajax({
        url: 'dashboard-api/new-admissions-count', // Replace with your action URL
        type: 'GET',
        dataType: 'json',
        success: function(response) {

          admissionsLineChart.data.labels = response.labels; // Update labels (class names)
          admissionsLineChart.data.datasets[0].data = response.data; // Update data (new admission counts)
          admissionsLineChart.update(); // Refresh chart
        },
        error: function(xhr, status, error) {
          console.error('Error fetching chart data:', error);
        }
      });
    }

    // Call the function to fetch and render the chart data
    updateAdmissionsChart();
  });
  
</script>
<script>
$("#academic-year-dropdown").on("change", function() {
    var selectedYearId = $(this).val();

    $.ajax({
        url: 'dashboard-api/set-academic-year-id',
        type: 'GET',
        data: {
            academicYearId: selectedYearId
        },
        success: function(response) {
            academicYearId = response; // IMPORTANT: Update the global variable
            updateDashboardData();  // Reload all charts
        },
        error: function(xhr, status, error) {
            console.error("Error setting academic year:", error);
        }
    });
});
</script>

<script>
  $(document).ready(function() {
    // AJAX request to fetch data from the server
    $.ajax({
      url: 'dashboard-api/academicwise-students-count', // API endpoint
      method: 'GET',
      dataType: 'json',
      success: function(data) {
        if (data.status === 'success') {
          const ctx = document.getElementById('studentsLineChart').getContext('2d');

          // Create the line chart
          new Chart(ctx, {
            type: 'line',
            data: {
              labels: data.labels, // Academic years
              datasets: [{
                label: 'Total Students',
                data: data.data, // Student counts
                borderColor: 'rgba(75, 192, 192, 1)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderWidth: 2,
                fill: true,
                tension: 0.4, // Smooth curve
              }]
            },
            options: {
              responsive: true,
              plugins: {
                legend: {
                  display: true,
                  position: 'top'
                },
                tooltip: {
                  enabled: true
                },
                datalabels: {
                  color: 'black', // Text color
                  anchor: 'end', // Position of the label
                  align: 'top', // Alignment of the label
                  formatter: function(value, context) {
                    return value; // Show the data value
                  },
                  font: {
                    size: 12, // Font size
                    weight: 'bold'
                  }
                }
              },
              scales: {
                x: {
                  title: {
                    display: true,
                    text: 'Academic Year',
                    font: {
                      size: 14
                    }
                  }
                },
                y: {
                  title: {
                    display: true,
                    text: 'Total Students',
                    font: {
                      size: 14
                    }
                  },
                  beginAtZero: true
                }
              }
            },
            plugins: [ChartDataLabels] // Enable the plugin
          });
        } else {
          console.error('Error fetching data:', data.message);
        }
      },
      error: function(xhr, status, error) {
        console.error('AJAX Error:', error);
      }
    });
  });
</script>




