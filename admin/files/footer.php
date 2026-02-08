<script src="<?php echo URL ;?>scripts/scripts.js"></script> 	 
<script src="<?php echo URL ;?>vendor/slimScroll/jquery.slimscroll.min.js"></script>
<script src="<?php echo URL ;?>vendor/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="<?php echo URL ;?>vendor/jquery-flot/jquery.flot.js"></script>
<script src="<?php echo URL ;?>vendor/jquery-flot/jquery.flot.resize.js"></script>
<script src="<?php echo URL ;?>vendor/jquery-flot/jquery.flot.pie.js"></script>
<script src="<?php echo URL ;?>vendor/flot.curvedlines/curvedLines.js"></script>
<script src="<?php echo URL ;?>vendor/jquery.flot.spline/index.js"></script>
<script src="<?php echo URL ;?>vendor/metisMenu/dist/metisMenu.min.js"></script>
<script src="<?php echo URL ;?>vendor/iCheck/icheck.min.js"></script>
<script src="<?php echo URL ;?>vendor/peity/jquery.peity.min.js"></script>
<script src="<?php echo URL ;?>vendor/sparkline/index.js"></script>
<script src="<?php echo URL ;?>vendor/bootstrap-datepicker-master/dist/js/bootstrap-datepicker.min.js"></script>
<!-- App scripts -->
<script src="<?php echo URL ;?>scripts/homer.js"></script>
<script src="<?php echo URL ;?>scripts/charts.js"></script> 
<script src="<?php echo URL ;?>vendor/select2-3.5.2/select2.min.js"></script>

<link rel="stylesheet" href="<?php echo URL ;?>vendor/summernote/dist/summernote.css" />
<link rel="stylesheet" href="<?php echo URL ;?>vendor/summernote/dist/summernote-bs3.css" />
<script src="<?php echo URL ;?>vendor/summernote/dist/summernote.min.js"></script>



	





<script>
$(function () {	
	$('#example1').dataTable( { 
		dom: "<'row'<'col-sm-4'l><'col-sm-4 text-center'B><'col-sm-4'f>>tp",
		"lengthMenu": [ [10, 25, 50, -1], [10, 25, 50, "All"] ],
		buttons: [
			{extend: 'copy',className: 'btn-sm'},
			{extend: 'csv',title: 'ExampleFile', className: 'btn-sm'},
			{extend: 'pdf', title: 'ExampleFile', className: 'btn-sm'},
			{extend: 'print',className: 'btn-sm'}
		]
	}); 
	$('#example11').dataTable( { 
		dom: "<'row'<'col-sm-4'l><'col-sm-4 text-center'B><'col-sm-4'f>>tp",
		"lengthMenu": [ [10, 25, 50, -1], [10, 25, 50, "All"] ],
		buttons: []
	}); 
	$('#example21').dataTable();
	$('#example2').DataTable({
        dom: 'Bfrtip',
		
        buttons: [
           
        ]		
    } );
	$('#example5').DataTable( {
		buttons: [
			'selectAll',
			'selectNone'
		],
		language: {
			buttons: {
				selectAll: "Select all items",
				selectNone: "Select none"
			}
		}
	} );
	$(".js-source-states").select2();  
	$(".select2").select2();  	
	$('.summernote').summernote({
	  height: 150,   //set editable area's height
	  codemirror: { // codemirror options
		theme: 'monokai'
	  }
	});	
});
        $(function(){ 
			$('#datapicker1').datepicker({format: 'yyyy-mm-dd'}).on('changeDate', function(e){$(this).datepicker('hide');});;
            $('#datapicker2').datepicker({format: 'yyyy-mm-dd'}).on('changeDate', function(e){$(this).datepicker('hide');});;
			$('#datapicker3').datepicker({format: 'yyyy-mm-dd'}).on('changeDate', function(e){$(this).datepicker('hide');});;		
			$('#datapicker4').datepicker({format: 'yyyy-mm-dd'}).on('changeDate', function(e){$(this).datepicker('hide');});;
            $('#datapicker5').datepicker({format: 'yyyy-mm-dd'}).on('changeDate', function(e){$(this).datepicker('hide');});;
			$('#datapicker6').datepicker({format: 'yyyy-mm-dd'}).on('changeDate', function(e){$(this).datepicker('hide');});;			
			$('#datapicker7').datepicker({format: 'yyyy-mm-dd'}).on('changeDate', function(e){$(this).datepicker('hide');});;
            $('#datapicker8').datepicker({format: 'yyyy-mm-dd'}).on('changeDate', function(e){$(this).datepicker('hide');});;
			$('#datapicker9').datepicker({format: 'yyyy-mm-dd'}).on('changeDate', function(e){$(this).datepicker('hide');});;
        }); 
    </script>