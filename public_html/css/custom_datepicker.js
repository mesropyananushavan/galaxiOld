var checkin = $('.dpd1').datepicker({
  format: 'mm/dd/y',
  onRender: function(date) {
     return date.valueOf() < now.valueOf() ? 'disabled' : '';
  }
}).on('changeDate', function(ev) {
  if (ev.date.valueOf() > checkout.date.valueOf()) {
     var newDate = new Date(ev.date)
     newDate.setDate(newDate.getDate() + 1);
     checkout.setValue(newDate);
  }
  console.log(newDate)
  
  checkin.hide();
  checkDateRangeValues();
  $('.dpd2')[0].focus();
}).data('datepicker');

var checkout = $('.dpd2').datepicker({
  format: 'mm/dd/y',
  onRender: function(date) {
     return date.valueOf() <= checkin.date.valueOf() ? 'disabled' : '';
  }
}).on('changeDate', function(ev) {
   checkout.hide();
   checkDateRangeValues();
}).data('datepicker');

function checkDateRangeValues(){
   console.log('aa');
   if($('.dpd1').val()!='' && $('.dpd2').val()!='') $(".dateRangeFilterBtn").removeAttr('disabled');
}