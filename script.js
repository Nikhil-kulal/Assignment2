$(document).ready(function() {
    $(".in").on("input", function() {
        if ($(this).val().trim() !== "") {
            $(this).css("border-color", "#6a5acd");
        } else {
            $(this).css("border-color", "#ddd");
        }
    });

    $("form").on("submit", function(event) {
        var isValid = true;
        
        $(".in").each(function() {
            if ($(this).val().trim() === "") {
                $(this).css("border-color", "red");
                isValid = false;
            } else {
                $(this).css("border-color", "#6a5acd");
            }
        });

        if (!isValid) {
            event.preventDefault();
            alert("Please fill in all fields before submitting.");
        }
    });
});
