const Toast = Swal.mixin({
    iconColor: "white",
    customClass: {
        popup: "colored-toast",
    },
    didOpen: (toast) => {
        toast.addEventListener("mouseenter", Swal.stopTimer);
        toast.addEventListener("mouseleave", Swal.resumeTimer);
    },
});
// настройки
// Добавление события при выборе файла пользователем
$("#upload").on("change", function () {
    var file = $(this)[0].files[0]; // Получить выбранный файл

    // Проверить, является ли файл изображением
    if (file && file.type.startsWith("image")) {
        var reader = new FileReader(); // Создать объект FileReader

        // Когда файл успешно прочитан
        reader.onload = function (e) {
            $("#uploadedPhotoProfil")[0].src = e.target.result; // Установить src для предпросмотра
            $("#uploadedPhotoProfil").css("display", "block"); // Показать изображение для предпросмотра
        };

        // Читать файл как URL данных (base64)
        reader.readAsDataURL(file);
    } else {
        Toast.fire({
            icon: "warning",
            title: "Загружаемый файл должен быть изображением!",
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true,
            toast: true,
            position: "top-end",
        });
    }
});

$(".buttonEditEmailUser").on("click", function () {
    $("#formModalUsersEditEmail").modal("show");
});

$(".btnCancelVeify").on("click", function () {
    $("#passwordVerify").removeClass("is-invalid");
    $("#passwordVerify").val("");
    $("#passwordVerify").removeClass("invalid-feedback");
});

$(".fotoProfile").on("click", function () {
    const urlImg = $(this).data("url-img");
    $(".urlShowProfilImg").attr("src", urlImg);
    $("#gambarModal").modal("show");
});
