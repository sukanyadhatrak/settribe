

$(document).ready(function()
{

    $('.delete_student').click(function (e) {
        e.preventDefault();

        var RegId  = $(this).val();
        //alert(RegId);


        swal({
                title: "Are you sure?",
                text: "Once deleted, you will not be able to recover !",
                icon: "warning",
                buttons: true,
                dangerMode: true,
                })
                .then((willDelete) => {
                if (willDelete) {
                   
                    $.ajax({
                        method: "POST",
                        url: "code.php",
                        data: {
                            'RegId':RegId,
                            'delete_student': true
                        },
                        success: function (response){
                                console.log(response);
                                if (response == 200)
                                {
                                        swal("success!", "Student has been deleted", "success");

                                }
                                else if(response == 500)
                                {
                                      swal ("Error!", "Something went wrong", "Error");

                                }
                        }

                    });
                } else {
                    swal("Your imaginary file is safe!");
                }
});
    });

    

});