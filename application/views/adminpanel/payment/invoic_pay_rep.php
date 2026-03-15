<div class="container">
<div class="card">
  <div class="card-header bg-primary"><span style="color:#FFFFFF"><?php echo $title; ?></span>    
  </div>
  <div class="card-body table-responsive">  
      <table class="display table table-bordered" style="width:100%;" id="table">
        <thead>
            <tr class="flora" style="border:2px solid black; border-color:#0E3EC1;">
            	<th >SL.No</th>
            	<th >Publisher</th>
                <th >Order Number</th>
                <th >Invoice No</th>
                <th>Date</th>
          	   <th >Payment Mode</th> 
                <th >received To</th>
                <th > Total </th>
                 <th >Pay</th>
                <th >Due</th>
                 <th >Status</th>
            </tr>
        </thead>
        <tbody>
        <?php
           
				
           ?>
            <tr>
            	<td></td>
                 <td></td>
                  <td></td>
                   <td></td>
                    <td></td>
                     <td></td>
                      <td></td>
                <td></td>
                <td></td>
                <td></td>
                 <td></td>
            </tr>
           
        </tbody>
    </table>
</div>
    <div class="card-footer"></div>

</div>
</div>
  <div class="container"></div> 
  <script>
    $(document).ready(function(){
        $('#table').DataTable();
    });
  </script>