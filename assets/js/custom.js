 $("#ModalTab").on('click',function(){
        $("#myModal").modal();
    });
    $("#myModal").on('hidden.bs.modal',function(){
        var imgSrc = $("#img_name").val(); 
        var valueIn = imgSrc.replace('https://erpmanager.vplusu.com/images/','');
        if (imgSrc == '')  {
            var imagem = 'img/placeholder.png';
           $('#prev_img').attr('src',imagem);
        } else {
            $("#prev_img").attr('src',imgSrc);
        }

        $("#img_name").val(valueIn); 
    });
    $(".hider-tab").on('click',function(){
    var imagem = 'img/placeholder.png';
    $('#prev_img').attr('src',imagem);
    $('#img_name').val('');
    });

/*Link For Upload Section*/
$("#callModalTab").on('click',function(){
    $("#myTabModal").modal();
});
$("#myTabModal").on('hidden.bs.modal',function(){
    var fileLink = $("#file_link").val(); 
    var valueIn = fileLink.replace('https://erpmanager.vplusu.com/images/','');
    if (fileLink == '') {
      var pathm = 'No File Selected';
        document.getElementById("prev_link").innerHTML = pathm;
    } else {
        document.getElementById("prev_link").innerHTML = valueIn;
    }

    $("#file_link").val(valueIn); 
});
$(".hider").on('click',function(){
var pathm = 'No File Selected';
 document.getElementById("prev_link").innerHTML = pathm;
$('#file_link').val('');
});
$(document).ready(function(){
    $(".editCatModal").click(function(){
        var id = $(this).attr('catId');
        var data = {'id':id};
        $.ajax({
            method:"POST",
            url:"gallery/viewEditCate",
            data:data,
            success:function(data){
                $(".print-status").html(data);
                $("#viewEditCategory").modal("show");
            }
        });
    });
});

function delConf(id){    
    var url = $("#uri_seg").val();
    var data = {"id":id,"url":url};
     jQuery.ajax({
               url:'register/confDel',
               method : "post",
               data : data,
               success: function(data){
                   jQuery('body').append(data);
                    jQuery('.alert-width').fadeIn('slow');
               },
               error: function(){
                   alert("Somthing went wrong");
               }
           });
}
