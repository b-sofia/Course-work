$(".cancelModalAddQuiz, .cancelModalEditQuiz").on("click", function () {
    $(".modalAdminQuiz")[0].reset();
    $(
        "#formModalAdminQuiz #deskripsi, #formModalAdminQuiz #title, #formEditModalAdminQuiz #deskripsiEdit, #formEditModalAdminQuiz #titleEdit"
    ).removeClass("is-invalid");
    $(
        "#formModalAdminQuiz #deskripsi, #formModalAdminQuiz #title, #formEditModalAdminQuiz #deskripsiEdit, #formEditModalAdminQuiz #titleEdit"
    ).removeClass("invalid-feedback");
    $("#formModalAdminQuiz #deskripsi, #formModalAdminQuiz #title").val("");
});

// редактирование викторины
$(".buttonEditQuiz").on("click", function () {
    const title = $(this).data("title-quiz");
    const desc = $(this).data("desc-quiz");
    const codeQuiz = $(this).data("code-quiz");
    // Убираем логику со статусом (Aktif/Nonaktif)
    $("#titleEdit").val(title);
    $("#deskripsiEdit").val(desc);
    $(".codeQuiz").val(codeQuiz);
    $("#formEditModalAdminQuiz").modal("show");
});

// удаление викторины
$(".buttonDeleteQuiz").on("click", function () {
    const data = $(this).data("title-quiz");
    const action = $(this).data("code-quiz");
    $(".quizMessagesDelete").html(
        "Вы уверены, что хотите удалить викторину с названием <strong>'" +
            data +
            "'</strong> ? Все связанные данные, включая вопросы и ответы, будут также удалены!"
    );
    $("#formDeleteQuiz").attr("action", "/admin/data-quiz/delete/" + action);
    $("#deleteQuizConfirm").modal("show");
});
