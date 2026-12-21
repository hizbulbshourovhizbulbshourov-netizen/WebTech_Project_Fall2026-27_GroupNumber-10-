// Reset / Clear button: page reload chara form er shob field faka kore
function clearForm(formId) {
    var form = document.getElementById(formId);
    var fields = form.elements;

    for (var i = 0; i < fields.length; i++) {
        var f = fields[i];

        if (f.type == "submit" || f.type == "button" || f.type == "reset" || f.type == "hidden") {
            continue;
        }

        if (f.type == "radio" || f.type == "checkbox") {
            f.checked = false;
        } else if (f.type == "select-one") {
            f.selectedIndex = 0;
        } else if (f.type == "number") {
            f.value = f.min;      // jemon experience / minimum order er default 0
        } else {
            f.value = "";
        }
    }

    // PHP er error message
    var errors = form.getElementsByClassName("error");
    for (var j = 0; j < errors.length; j++) {
        errors[j].innerHTML = "";
    }

    // JavaScript validation er message box
    var boxes = form.querySelectorAll('[id$="Message"]');
    for (var k = 0; k < boxes.length; k++) {
        boxes[k].innerHTML = "";
    }
}
