// Page reload chara live search (AJAX + JSON)

function loadData(role, columns) {
    var xhttp = new XMLHttpRequest();
    var searchdata = document.getElementById("searchkey").value;

    xhttp.onreadystatechange = function () {
        if (this.readyState == 4) {
            if (this.status == 200) {
                var rows = JSON.parse(this.responseText);
                showRows(role, columns, rows);
            } else if (this.status == 401) {
                window.location = "login.php";
            }
        }
    };

    xhttp.open("GET", "../../Controller/" + role + "_search_control.php?q=" + encodeURIComponent(searchdata), true);
    xhttp.send();
}

function showRows(role, columns, rows) {
    var tbody = document.getElementById("resultBody");
    tbody.innerHTML = "";

    if (rows.length == 0) {
        var emptyRow = document.createElement("tr");
        var emptyCell = document.createElement("td");
        emptyCell.colSpan = columns.length + 1;
        emptyCell.textContent = "No records found.";
        emptyRow.appendChild(emptyCell);
        tbody.appendChild(emptyRow);
        return;
    }

    for (var i = 0; i < rows.length; i++) {
        var row = rows[i];
        var tr = document.createElement("tr");

        for (var j = 0; j < columns.length; j++) {
            var td = document.createElement("td");
            td.textContent = row[columns[j]];   // textContent, tai script inject hobe na
            tr.appendChild(td);
        }

        var actions = document.createElement("td");
        actions.className = "actions";

        var viewLink = document.createElement("a");
        viewLink.href = role + "_view.php?id=" + row.id;
        viewLink.textContent = "View";

        var editLink = document.createElement("a");
        editLink.href = role + "_edit.php?id=" + row.id;
        editLink.textContent = "Edit";

        var form = document.createElement("form");
        form.method = "post";
        form.action = "";
        form.onsubmit = function () {
            return confirm("Delete this record?");
        };

        var hidden = document.createElement("input");
        hidden.type = "hidden";
        hidden.name = "id";
        hidden.value = row.id;

        var button = document.createElement("button");
        button.type = "submit";
        button.name = "delete";
        button.textContent = "Delete";

        form.appendChild(hidden);
        form.appendChild(button);

        actions.appendChild(viewLink);
        actions.appendChild(document.createTextNode(" | "));
        actions.appendChild(editLink);
        actions.appendChild(document.createTextNode(" | "));
        actions.appendChild(form);

        tr.appendChild(actions);
        tbody.appendChild(tr);
    }
}
