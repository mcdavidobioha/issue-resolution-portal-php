$(document).ready(function(){

 function load_unseen_notification(view = '')
 {
  $.ajax({
   url:"../../cel-plugins/library/ajaxnotifications/fetch.php",
   method:"POST",
   data:{view:view},
   dataType:"json",
   success:function(data)
   {
    $('.dropdown-menu-content').html(data.notification);
    if(data.unseen_notification > 0)
    {
     $('.count').html(data.unseen_notification);
    }
   }
  });
 }

 load_unseen_notification();

 $('#dispenseform').on('submit', function(event){
  event.preventDefault();
  if($('#walletid').val() != '' && $('#card6').val() != '')
  {
   var form_data = $(this).serialize();
   $.ajax({
    url:"../../cel-plugins/library/ajaxnotifications/insert.php",
    method:"POST",
    data:form_data,
    success:function(data)
    {
     console.log('success')
     $('#dispenseform')[0].reset();
     load_unseen_notification();
    }
   });
  }
  else
  {
      console.log('error')
   if ($('#walletid').val() == ''){

    alert('Wallet cannot be empty')
   }
  }
 });

 $(document).click( '.dropdown-toggle', function(){
  $('.count').html('');
  load_unseen_notification('yes');
 });

 setInterval(function(){
  load_unseen_notification();
 }, 5000);

});
