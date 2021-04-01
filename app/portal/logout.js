
$(document).ready(function(){
setInterval(function(){
        $.get("../../cel-plugins/library/config/functions.php", function(data){
        if(data==0)
            alert( 'You have been logged out for inactivity, kindly login in to continue')
            window.location.reload()
        });
    },1*60*20000);
});
