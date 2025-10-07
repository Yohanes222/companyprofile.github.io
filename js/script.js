$(document).ready(function () {
    console.log("Script.js berhasil dimuat!");


    //menghilangkan tombol search
    //$('#tombol-cari').hide();



    $('#katakunci, #katakuncitutors').on('keyup', function () {
        var katakunci = $('#katakunci').val();
        var katakuncitutors = $('#katakuncitutors').val();

        if (katakunci !== '') {
            $('#container').load('../ajax/halaman.php?katakunci=' + encodeURIComponent(katakunci));
        }
        if (katakuncitutors !== '') {
            var katakuncitutors = $(this).val();
            // if (kata.length > 2 || kata.length === 0) { // Hindari request kalau terlalu pendek
                $('#containertutors').load('../admin/tutors.php?katakuncitutors=' + encodeURIComponent(katakuncitutors));
            //}
        }
    });

});




