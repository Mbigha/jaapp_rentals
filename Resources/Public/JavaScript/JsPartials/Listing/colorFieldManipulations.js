
$(function (){
    $('#listCarForm-7-other-color').remove();
    if ($('.colorField').val() == 'other') {
        $('#colorInputField').removeClass("d-none");
    }

    $('.colorField').change(function (){
        if ($(this).val() == 'other'){
            $('#colorInputField').removeClass("d-none");
        } else {
            $('#colorInputField').addClass("d-none");
        }
    });

    $('.colorField').select2({
        templateResult: formatColor,
        templateSelection: formatSelectedColorDisplayedInContainerBox
    });

    function formatColor(color) {
        if (!color.id) {
            return color.text;
        }
        let stringArray = color.text.split("|");
        let $color = $(
            '<div class="d-flex justify-content-between align-items-center"><span>' + stringArray[0] + '</span> ' +
          '<span class="colorSelectOption --bg" style="background-color:' + stringArray[1] +'"></span></div>'
        );
        return $color;
    }

    function formatSelectedColorDisplayedInContainerBox(color) {
        if (!color.id) {
            return color.text;
        }

        let $color = $(
            '<span><span></span></span>'
        );

        // Use .text() instead of HTML string concatenation to avoid script injection issues
        let stringArray = color.text.split("|");
        $color.find("span").text(stringArray[0]);

        return $color;
    }
});

