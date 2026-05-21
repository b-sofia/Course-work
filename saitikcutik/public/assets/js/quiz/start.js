// подтверждение отправки викторины пользователем
$(".buttonSumbitQuiz").on("click", function (e) {
    e.preventDefault();
    $("#submitQuiz").modal("show");
});

$(".confirmQuiz").on("click", function () {
    localStorage.clear();
    $("#quizForm").submit();
});

// функция для сохранения ответов пользователя перед отправкой
document
    .querySelectorAll('input[type="radio"]')
    .forEach(function (radioButton) {
        radioButton.addEventListener("change", function () {
            // Используем radioButton.name как уникальный ключ
            const groupName = radioButton.name;
            localStorage.setItem("quiz_" + groupName, radioButton.id);
        });
    });

// восстановление сохранённых ответов при загрузке страницы
document
    .querySelectorAll('input[type="radio"]')
    .forEach(function (radioButton) {
        const groupName = radioButton.name;
        const selectedId = localStorage.getItem("quiz_" + groupName);

        if (selectedId) {
            radioButton.checked = radioButton.id === selectedId;
        }
    });

$(".btlQuiz").on("click", function () {
    localStorage.clear();
});
