<link href='<?php echo $domainUrl ?>/lib/css/customreport.css' rel="stylesheet">
<div class="container">
  
<div class="new4"></div>
<div class="text-center">
<h2> Academic Year (<?php echo \app\components\Helper::getAcademicYearInfo($currentAcademicYear);?>) - Fees Structure List  </h2>
</div>
<br>
<table  border="1" style="font-size:16px">
<tbody>
    <tr >
      <th  width="25%" class="text-left text-bold reservation__fontcolor" style="padding: 10px">GRADE</th>
      <th width="15%" class="text-left text-bold reservation__fontcolor" style="padding: 10px">ADMISSION FEES</th>
      <th width="15%" class="text-left text-bold reservation__fontcolor" style="padding: 10px">MATERIAL FEES</th>
      <th width="15%" class="text-left text-bold reservation__fontcolor" style="padding: 10px">TERM I FEES</th>
      <th width="15%" class="text-left text-bold reservation__fontcolor" style="padding: 10px">TERM II FEES</th>
      <th width="15%" class="text-left text-bold reservation__fontcolor" style="padding: 10px">TERM III FEES</th>
    </tr>
    </tbody>
    </table>

    <table class="nostripe" border="1"  style="font-size:16px">
    <tbody>
    <?php
    foreach ($feesStructureContainer as $key => $feesStructureData) {
    ?>
    <tr>
      <td width="25%" class="text-left" style="padding: 15px">
            <?php echo $key; ?>
          </td>
          <td width="15%" class="text-left" style="padding: 15px">
            <?php echo isset($feesStructureData[1])?$feesStructureData[1]:''; ?>
          </td>
          <td width="15%" class="text-left" style="padding: 15px">
            <?php echo isset($feesStructureData[2])?$feesStructureData[2]:''; ?>
          </td>
          <td width="15%" class="text-left" style="padding: 15px">
            <?php echo isset($feesStructureData[3])?$feesStructureData[3]:''; ?>
          </td>
          <td width="15%" class="text-left" style="padding: 15px">
            <?php echo isset($feesStructureData[4])?$feesStructureData[4]:''; ?>
          </td>
          <td width="15%" class="text-left" style="padding: 15px">
            <?php echo isset($feesStructureData[5])?$feesStructureData[5]:''; ?>
          </td>
    </tr>
    <?php } ?>
    </tbody>
  </table>
</div>
</div>