<footer class="app-footer">
    <div class="container text-center py-3">

        <small class="copyright">
            &copy; <?php echo 'Issue Resolution Portal' . ' - ' . $sitename . ' ' . date('Y'); ?>
        </small>

    </div>
</footer><!--//app-footer-->

</div><!--//app-wrapper-->


<!-- Javascript -->
<script type="text/javascript" src="../../cel-plugins/dist/vendor/jquery/jquery-3.5.1.min.js"></script>
<script src="../../cel-plugins/dist/vendor/popper/popper.min.js"></script>
<script src="../../cel-plugins/dist/bootstrap/js/bootstrap.min.js"></script>
<!--datatable-->
<script type="application/javascript" src="../../cel-plugins/dist/vendor/datatables/js/jquey.dataTables.min.js"></script>
<script type="application/javascript" src="../../cel-plugins/dist/vendor/datatables/js/datatables.min.js"></script>

<script type="application/javascript" src="../../cel-plugins/dist/vendor/datatables/js/dataTables.responsive.min.js"></script>
<script type="application/javascript" src="../../cel-plugins/dist/vendor/datatables/js/dataTables.buttons.min.js"></script>
<script type="application/javascript" src="../../cel-plugins/dist/vendor/datatables/js/pdfmake.min.js"></script>
<script type="application/javascript" src="../../cel-plugins/dist/vendor/datatables/js/jszip.min.js"></script>
<script type="application/javascript" src="../../cel-plugins/dist/vendor/datatables/js/buttons.html5.min.js"></script>
<script type="application/javascript" src="../../cel-plugins/dist/vendor/datatables/js/buttons.print.min.js"></script>
<script type="application/javascript" src="../../cel-plugins/dist/vendor/datatables/js/vfs_fonts.js"></script>
<script type="application/javascript" src="../../cel-plugins/dist/vendor/datatables/js/dataTables.bootstrap5.min.js"></script>



<script src="../../cel-plugins/dist/js/custom.js"></script>
<script src="../../cel-plugins/dist/vendor/muilt-upload/multi-upload.js"></script>
<script src="../../cel-plugins/dist/vendor/fancybox/jquery.fancybox.js"></script>
<script src="../../cel-plugins/dist/vendor/jspdf/jspdf.debug.js"></script>
<script src="../../cel-plugins/dist/vendor/jspdf/html2canvas.min.js"></script>
<script src="../../cel-plugins/dist/vendor/jspdf/polyfills.umd.js"></script>
<!-- Page Specific JS -->
<script src="../../cel-plugins/dist/cel-app/js/app.js"></script>
<!--alerts-->
<script src="../../cel-plugins/dist/vendor/toastr/toastr.min.js"></script>
<script src="../../cel-plugins/dist/vendor/sweetalert2/js/sweetalert2.all.min.js"></script>
<script src="../../cel-plugins/dist/vendor/lightbox/js/lightbox.min.js"></script>
<script src="../../cel-plugins/dist/vendor/jqueryrollingnumber/numscroller-1.0.js"></script>
<script type="application/javascript" src="../../cel-plugins/dist/vendor/avatar-upload/script.js"></script>
<script>
  // submit on enter key press
document.onkeydown=function(evt){
        var keyCode = evt ? (evt.which ? evt.which : evt.keyCode) : event.keyCode;
        if(keyCode == 13)
        {
            //your function call here
            document.search.submit();
        }
    }
     //
    //  $(document).ready(function (){
    //
    //     $('.dropdown-menu-content').load('../../cel-plugins/library/notification/Ajax/Notification.php');
    //     $('.count').text('0').hide();
    //
    //     var counter = 0;
    //
    //     $('#form-submit').on('submit', function(event){
    //         event.preventDefault();
    //
    //         var subject = $('#subject').val().trim();
    //         var comment = $('#comment').val().trim();
    //
    //         $('#sub-error').text('');
    //         $('#com-error').text('');
    //
    //         if(subject != '' && comment != ''){
    //
    //             $.ajax({
    //                 type: "POST",
    //                 url: "../../cel-plugins/library/notification/Ajax/Ins_notification.php",
    //                 data: { 'subject' : subject, 'comment' : comment },
    //                 success: function (response) {
    //                     var status = JSON.parse(response);
    //                     if(status.status == 101){
    //                         counter++;
    //                         $('.count').text(counter).show();
    //                         $('.dropdown-menu-content').load('../../cel-plugins/library/notification/Ajax/Notification.php');
    //                         $("#form-submit").trigger("reset");
    //                         console.log(status.msg);
    //                     }
    //                     else{
    //                        console.log(status.msg);
    //                     }
    //                 }
    //             });
    //
    //         }
    //         else{
    //
    //             if(subject == ''){
    //                 $('#sub-error').text("Please Enter Subject");
    //             }
    //             if(comment == ''){
    //                 $('#com-error').text("Please Enter Comment");
    //             }
    //         }
    //
    //     });
    //
    //     $('#noti_count').on('click',function (){
    //         counter = 0;
    //         $('.count').text('0').hide();
    //     });
    //
    // });
//file upload

    $(document).ready(function () {
        if (window.File && window.FileList && window.FileReader) {
            $("#files").on("change", function (e) {
                var files = e.target.files,
                    filesLength = files.length;
                for (var i = 0; i < filesLength; i++) {
                    var f = files[i]
                    var fileReader = new FileReader();
                    fileReader.onload = (function (e) {
                        var file = e.target;
                        $("<span class=\"pip\">" +
                            "<img class=\"imageThumb\" src=\"" + e.target.result + "\" title=\"" + file.name + "\"/>" +
                            "<br/><span class=\"remove\">Remove <i class='bi bi-x-circle'></i></span>" +
                            "</span>").insertAfter("#files");

                        $(".remove").click(function () {
                            $(this).parent(".pip").remove();
                        });

                    });
                    fileReader.readAsDataURL(f);
                }
            });
        } else {
            alert("Your browser doesn't support to File API")
        }
    });


    //            Textarea counter
    $('textarea').keyup(function () {

        var characterCount = $(this).val().length,
            current = $('#current'),
            maximum = $('#maximum'),
            theCount = $('#the-count');

        current.text(characterCount);


        /*This isn't entirely necessary, just playin around*/
        if (characterCount < 70) {
            current.css('color', '#666');
        }
        if (characterCount > 70 && characterCount < 90) {
            current.css('color', '#6d5555');
        }
        if (characterCount > 90 && characterCount < 100) {
            current.css('color', '#793535');
        }
        if (characterCount > 100 && characterCount < 120) {
            current.css('color', '#841c1c');
        }
        if (characterCount > 120 && characterCount < 139) {
            current.css('color', '#8f0001');
        }

        if (characterCount >= 140) {
            maximum.css('color', '#8f0001');
            current.css('color', '#8f0001');
            theCount.css('font-weight', 'bold');
        } else {
            maximum.css('color', '#666');
            theCount.css('font-weight', 'normal');
        }


    });
    //fancybox
    $(document).ready(function () {
        $('.fancybox').fancybox({
            toolbar: false,
            smallBtn: true,
        //      'width': 800,
        // 'height': 800,
        // 'transitionIn': 'elastic', // this option is for v1.3.4
        // 'transitionOut': 'elastic', // this option is for v1.3.4
            iframe: {
                preload: false
            }
        });
        $('#celfancybox').fancybox({
            buttons: [
                "zoom",
                "share",
                // "slideShow",
                "fullScreen",
                "download",
                "thumbs",
                "close"
            ], arrows: true, infobar: true,

            animationEffect: "zoom",

            // Duration in ms for open/close animation
            animationDuration: 366,

            // Should image change opacity while zooming
            // If opacity is "auto", then opacity will be changed if image and thumbnail have different aspect ratios
            zoomOpacity: "auto",

            // Transition effect between slides
            //
            // Possible values:
            //   false            - disable
            //   "fade'
            //   "slide'
            //   "circular'
            //   "tube'
            //   "zoom-in-out'
            //   "rotate'
            //
            transitionEffect: "fade",

            // Duration in ms for transition animation
            transitionDuration: 366,
        });
    });
    //  Prevent refresh


    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }

    //        table
    $(document).ready(function () {
        var table = $('#example').DataTable({
            dom: 'Bfrtip',
            responsive: true,
            select: true,
            colReorder: false,
            //     buttons: [
            //     {
            //         extend: 'collection',
            //         text: 'Export',
            //         buttons: [
            //             'copy',
            //             'excel',
            //             'csv',
            //             'pdf',
            //             'print'
            //         ]
            //     }
            // ]
        });
    });

</script>

</body>
</html>
