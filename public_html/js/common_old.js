jQuery(document).ready(function() {   
	// DataTable
		$('#addCheck .form-control[data-type="shop_id"]').change(function() {			
			var shopId = $(this).val();		
			var typeId = $('#addCheck .cardTypeId').val();	
			$.post("ajax.php", {action: 'getDiscount', table : 'shops', id: shopId, percent: typeId}, function(result){
				$('.sale').val(result + '%');
				$('.sale').attr('max',result);
				var price = $('#addCheck .form-control[data-type="price"]').val();
			    if(price != ''){
			    	var sale = $('.sale').val();		    	
			    	sale = sale.match(/\d+/);
		     		var total_price =Math.round((price - (price * sale /100))/10) * 10;
		     		$('.total_price').val(total_price + ' ' + 'AMD');
		     		$('#addCheck .action-btn').removeAttr( "disabled" );
			    }	
		    });
		});

		$('#addCheck .form-control[data-type="price"]').on('input',function(e){			
	     	var price = $('#addCheck .form-control[data-type="price"]').val();
	     	var sale = $('.sale').val();
	     	if(sale != '%'){
	     		sale = sale.match(/\d+/);
	     		var total_price =Math.round((price - (price * sale /100))/10) * 10;
	     		$('.total_price').val(total_price + ' ' + 'AMD');
	     		$('#addCheck .action-btn').removeAttr( "disabled" );
	     	}else{
	     		if($('#addCheck .form-control[data-type="shop_id"]').val()!= '')
				{
					var shopId = $('#addCheck .form-control[data-type="shop_id"]').val();		
					var typeId = $('#addCheck .cardTypeId').val();
					$.post("ajax.php", {action: 'getDiscount', table : 'shops', id: shopId, percent: typeId}, function(result){	
						$('.sale').val(result + '%');
						$('.sale').attr('max',result);
				    	sale = result.match(/\d+/);
			     		var total_price =Math.round((price - (price * sale /100))/10) * 10;
			     		$('.total_price').val(total_price + ' ' + 'AMD');
			     		$('#addCheck .action-btn').removeAttr( "disabled" );				   
				    });
				}
	     	}	     	

	    });
	$('#addCheck .form-control[data-type="discount"]').on('input',function(e){
	 var maxDiscount = $(this).attr('max');
	 var discount = $(this).val().match(/\d+/);;
	 if (parseInt(discount[0]) > parseInt(maxDiscount) ){
	 	$(this).val(maxDiscount);
	 }
	});
	$('#addCheck .form-control[data-type="discount"]').on('input',function(e){
		var price = $('#addCheck .form-control[data-type="price"]').val();
		var sale = $(this).val();
		if(sale != '%'){
			sale = sale.match(/\d+/);
			var total_price =Math.round((price - (price * sale /100))/10) * 10;
			$('.total_price').val(total_price + ' ' + 'AMD');
			$('#addCheck .action-btn').removeAttr( "disabled" );
		}else{
			if($('#addCheck .form-control[data-type="shop_id"]').val()!= '')
			{
				var shopId = $('#addCheck .form-control[data-type="shop_id"]').val();
				var typeId = $('#addCheck .cardTypeId').val();
				$.post("ajax.php", {action: 'getDiscount', table : 'shops', id: shopId, percent: typeId}, function(result){
					$('.sale').val(result + '%');
					sale = result.match(/\d+/);
					var total_price =Math.round((price - (price * sale /100))/10) * 10;
					$('.total_price').val(total_price + ' ' + 'AMD');
					$('#addCheck .action-btn').removeAttr( "disabled" );
				});
			}
		}

	});


	$('#addService .form-control[data-type="service_id"]').change(function() {
		var serviceId = $(this).val();
		var typeId = $('#addService .cardTypeId').val();
		$.post("ajax.php", {action: 'getDiscountService', table : 'shops', id: serviceId, percent: typeId}, function(result){
			$('#addService .form-control[data-type="discount"]').val(result);
		});
	});

	if ($("#table2").length || $("#tableExcel").length){
	    table2 = jQuery('#table2').DataTable({
	      "sPaginationType": "full_numbers",
	      "aaSorting": [[0, 'desc']],
	      "language": {
                "url": "./js/advanced-datatable/hy.json"
            },
			dom: 'Blfrtip',
			buttons: [
				{
					extend: 'excel',
					text: '<button class="btn btn-success m-l-15">Excel <i class="fa fa-table"></i></button>',
				},
			],
          "footerCallback": function ( row, data, start, end, display ) {
	            if($('#table2 tbody tr').length>0){
	                var api = this.api(), data;
	                // Total over all pages
	                $('#table2 tfoot .total-sum').each(function() {
	                    index = $('#table2 tfoot th').index(this);
	                    total = api.column( index, { search: 'applied'} ).data().reduce( function (a, b) { return Number(a) + Number(b); });
	                    $( api.column( index ).footer() ).html(total);
	                })
	            }
	        }
	    });
	     $('.min, .max').keyup( function() {		 	    	
	        table2.draw();
	    } );
	    table = jQuery('#tableExcel').DataTable({
	      "sPaginationType": "full_numbers",
	      "aaSorting": [[0, 'desc']],
	      "language": {
                "url": "./js/advanced-datatable/hy.json"
            },
           dom: 'Blfrtip',
	        buttons: [
	        {
	            extend: 'excel',
	            text: '<button class="btn btn-success m-l-15">Excel <i class="fa fa-table"></i></button>',
	        },
	        ],
          "footerCallback": function ( row, data, start, end, display ) {
	            if($('#tableExcel tbody tr').length>0){
	                var api = this.api(), data;
	                // Total over all pages
	                $('#tableExcel tfoot .total-sum').each(function() {
	                    index = $('#tableExcel tfoot th').index(this);
	                    total = api.column( index, { search: 'applied'} ).data().reduce( function (a, b) { return Number(a) + Number(b); });
	                    $( api.column( index ).footer() ).html(total);
	                })
	            }
	        }
	    }); 
	     $('.min, .max').keyup( function() {		 	    	
	        table.draw();
	    } );
		// Apply the search
	    $tr='';
	    for(i=0;i<$('.dataTable thead tr th:not(.hide)').length;i++) $tr+='<td><input type="text" class="form-control input-sm" placeholder="Փնտրել"></td>';
	    $('.dataTable thead').append('<tr class="column-search">'+$tr+'</tr>')

	    $('.dataTable thead').on( 'keyup', '.column-search td input', function () {
	        $('.dataTable').DataTable().column( $('.dataTable thead .column-search td input').index(this) ).search($(this).val()).draw();
	    });
	    // Chosen Select
   		jQuery("#table2_wrapper select").chosen({
	      'min-width': '100px',
	      'white-space': 'nowrap',
	      disable_search_threshold: 10
	    });
	    $("#showDeletedEntries").click(function() {
	    	$(this).attr("checked", $(this).attr("checked"));
	    	if($(this).attr("checked")) table.columns(0).search( '' ).draw();
	    	else table.columns(0).search( 'active' ).draw();
	    });
	}
});
// Chosen Select
if ($(".chosen-select").length)	
	$(".chosen-select").chosen({'width':'100%'});	  	
//by Vardges Vardanyan
var $ID=0, data={};
//js for add or edit ajax call
$( '.outOfGroup' ).on('change' , function () {	
	$(".otherShop").each(function(){
		$('.chosen-select').prop("disabled", true ).trigger("chosen:updated");
	 	$(this).parents(".form-group").removeClass("hide");
	 	$('.chosen-select').removeClass("required");
	 	$('.otherShop').addClass("required");
	 })
})
$( '.inGroup' ).on('change' , function () {
	$(".otherShop").each(function(){
	 	$(this).parents(".form-group").addClass("hide");
	 	$('.chosen-select').addClass("required");
	 	$('.otherShop').removeClass("required");
	 	$('.chosen-select').prop("disabled", false ).trigger("chosen:updated");
	})
})
changeWorkPlace=false;
$('#editModal').find('.workinfo' ).on('change' , function () {
	$('#editModal').find('.form-group').removeClass("hide");
	changeWorkPlace=true;
})



$(".action-btn").click(function() {

	$this=$(this);
	$action=$this.attr('data-action');
	$table=$this.attr('data-table');
	// if ($table === 'users'){
	// 	$ID=$this.attr('data-id');
	// }
	$modal = $this.closest('.modal');
	$validate=true;
	
	data={};
	workinfo ={};

	if($action=='add' || $action=='edit'){ 

		$this.closest('.in').find('.mysql-data').each(function() {
			$that=$(this);	
			if($that.hasClass('checkbox-permissions')){				
				$value = 1;
                $isNotNull=false;
				$that.find('input:checked').each(function() {
					$value *= Number($(this).val());
                    $isNotNull=true;
				});
                if(!$isNotNull) $value=0;
			}
			else{
				$value=$that.val();				
				//check is type an array, if true generate array to string 		
				if(Array.isArray($value)) $value = $value.toString();
				if ($value != null)
				$value=$value.trim();
			}			

			data[$that.attr('data-type')]=$value;


			if($that.hasClass('required') && $value==''){
				if($that.hasClass('chosen-select')) $that.parent().find('.chosen-single').addClass('error');
				else $that.addClass('error');
				$validate = false;
			}
			else $that.removeClass('error');

			// if($that.attr('data-type') == 'email'){
			// 	if(!($value.includes("@") && $value.includes("."))){
			// 		$that.addClass('error');
			// 		$validate = false;
			// 	}
			// }
			
		});
		if($table=="change_type"){
			data['is_ready'] = $('input[name=printing]:checked', '.form').val();
			data['given'] = $('input[name=given]:checked', '.form').val();		
		}
		if($table=="shops"){
			percent={};
			$this.closest('.in').find('.percent').each(function() {
				$that=$(this);				
				$value=$that.val();					
				percent[$that.attr('data-type')] = $value;							
			});
			data['percent']=JSON.stringify( percent );	
		}	
		if($table == 'clients' && $action == 'add'){							
			$('#addModal').find('.workinfo').each(function() {
				$that=$(this);				
				$value=$that.val();					
				workinfo[$that.attr('data-type')] = $value;									
			});		    
		}
		if($table == 'clients' && $action == 'edit' && changeWorkPlace){
			$('#editModal').find('.workinfo').each(function(){
				$that=$(this);				
				$value=$that.val();					
				workinfo[$that.attr('data-type')] = $value;								
			});			
	    }	
	}
	if($action =='changeCard'){

		$this.closest('.in').find('.form-control').each(function(){
			$that=$(this);
			$value=$that.val();			
			data[$that.attr('data-type')]=$value;
			if($that.hasClass('required') && $value==''){
				if($that.hasClass('chosen-select')) $that.parent().find('.chosen-single').addClass('error');
				else $that.addClass('error');
				$validate = false;
			}
			else $that.removeClass('error');
		});
	}

	if($validate){	
	//alert($ID);	
		$modal.find('.modal-footer').css('text-align','left').html('<h4><img src="images/loaders/loader6.gif" alt=""> Գործողությունը ընթացքի մեջ է</h4>');
		$.post("ajax.php", {action: $action, table : $table, id: $ID, workinfo:JSON.stringify(workinfo), data : JSON.stringify(data)},
		 function(result){		 	
			if($table=='clients' && parseInt(result) == result){				
				if($action == 'add'){
					location.href='profile.php?id='+result+'&page=shopping';			    	
			    }
			    if($action == 'edit'){																	
					location.reload();			    	
			    }			    		
			}else{ 
				checkResult(result);
			}
	    });
	}
});

function checkResult(result){

	if(result!='true'){
		alert(result);
    } 
	location.reload();
}

// cardholders.php?id=
$('#tableExcel tbody tr[data-href]').click(function(){
	location.href=$(this).data('href');
	
});




//get edit cntent and edit modal

$(".table tbody tr td:not(:last-child)").click(function() {

	$parent=$(this).parent();
	

	if($parent.hasClass('deleted') || $parent.hasClass('no-permission'))
		return false;


	$ID=$parent.attr('data-id');
	
	//in client card edit to show modal new card_id
	$card = $(this).closest('tr').find('td[data-type="card_id"]').text();
	$card_id = $(this).closest('tr').find('td[data-type="card_id"]').data('id');
	if($card != ""){
		let selOption = '<option selected value = '+$card_id+'> '+$card+'</option>';
		$( '#editModal .chosen-select' ).append( selOption );
	}
	//end



	$table=$('#editModal .action-btn').attr('data-table');
	
	$.post("ajax.php", {action: 'get_edit', table : $table, id: $ID}, function(result){		
        $data = JSON.parse(result);
        $percent = $("#editModal .percent");        
        $.each( $percent, function(){ 
        	percent = JSON.parse($data['percent']);
        	$(this).val(percent[$(this).data('type')]);
        });
		
		$.each( $data, function( key, value){

			$object=$("#editModal .mysql-data[data-type='"+key+"']");			
			if($object.hasClass('chosen-select')){
				$object.val(value.split(','));
				$object.trigger("chosen:updated");
			}
			else if($object.hasClass('wysiwyg')){
				$object.data("wysihtml5").editor.setValue(value);
			}
			else if($object.hasClass('tags')){
				$object.tagsinput('removeAll');
				$object.tagsinput('add', value);
			}
            else if($object.hasClass('checkbox-permissions')){

                    $object.find('input').each(function () {
                        $check = $(this);                        
                        $check.prop('checked', value == Number($check.val()));
                    });
            }else if($object.hasClass('freeCard')){
            	$object.val('0');
            }            
			else
				$object.val(value);				
		});

		if($table=='quiz'){
			$oldRadio='';
			$.post("ajax.php", {action: 'get_answers', id: $ID}, function(result){
				$data = JSON.parse(result);
				$correctId = $data['correct_id'];
				delete $data['correct_id'];
				$.each( $data, function( key, value ) {
					if($correctId==key) $checked='checked';
					else $checked='';			
					$oldRadio+='<div class="rdio rdio-success old-radio" data-id="'+key+'"><input type="radio" name="radio" value="'+value+'" id="oldRadio'+key+'" '+$checked+'><label for="oldRadio'+key+'">'+value+'</label><a class="text-danger"> <i class="glyphicon glyphicon-trash"></i></a></div>';
				});
				$('#editModal .answerRadio').html($oldRadio);
				$('#editModal .answersModal').modal();
			});
		}
		$('#editModal').modal();
    });
});

function getEdit(table,id,modal){
	$ID = id;
	$MODAL = modal;
	$.post("ajax.php", {action: 'get_edit', table : table, id: id}, function(result){
        $data = JSON.parse(result);
		$.each( $data, function( key, value){
			$object=$(modal+" .mysql-data[data-type='"+key+"']");
			if($object.hasClass('icheck')) $object.find("input[value='"+value+"']").parent().addClass('checked');
			else if($object.hasClass('wysiwyg')){
				alert('a');
				$object.val(value);
				$object.wysihtml5({color: true,html:true});
			}
			else if($object.hasClass('chosen-select')){
				$object.find('option').removeAttr('selected');
				selected = value.split(',');
				for(i=0;i<selected.length;i++)
					$object.find('option[value="'+selected[i]+'"]').attr('selected','selected');
				$object.chosen();
			} 
			else $object.val(value);
		});
		$(modal).modal();
    });
} 
//get delete modal
$(".table tbody tr td:last-child .btn-delete").click(function() {
	$parent=$(this).parent().parent();	
	$ID=$parent.attr('data-id');
	if($parent.hasClass('deleted'))
		$('#recModal').modal();
	else
		$('#delModal').modal();
});
//get publish modal
$(".table tbody tr td:last-child .btn-publish").click(function() {
	$parent=$(this).parent().parent();	
	$ID=$parent.attr('data-id');
	if($parent.hasClass('published'))
		$('#unpubModal').modal();
	else
		$('#pubModal').modal();
});
//get start/empty modal
$(".table tbody tr td:last-child .btn-start").click(function() {
	$parent=$(this).parent().parent();	
	$ID=$parent.attr('data-id');
	$('#startModal').modal();
});
$(".table tbody tr td:last-child .btn-empty").click(function() {
	$parent=$(this).parent().parent();	
	$ID=$parent.attr('data-id');
	$('#emptyModal').modal();
});

$("#checkboxSuccess").click(function() {	
	$.post("ajax.php", {action: 'toggleDeleted'}, function(result){ checkResult(result); });
});