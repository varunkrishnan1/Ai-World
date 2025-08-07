$(document).ready(function() {
    $('#imageForm').on('submit', function(e) {
        e.preventDefault();

        const prompt = $('#prompt').val();

        $.ajax({
            url: 'generate_image.php',
            type: 'POST',
            data: { prompt: prompt },
            dataType: 'json',
            success: function(response) {
                if (response.imageUrl) {
                    $('#output').html('<img src="' + response.imageUrl + '" alt="Generated Image" class="animate__animated animate__fadeIn">');
                } else {
                    $('#output').html('<p>There was an error generating the image.</p>');
                }
            },
            error: function() {
                $('#output').html('<p>There was an error generating the image.</p>');
            }
        });
    });
});
