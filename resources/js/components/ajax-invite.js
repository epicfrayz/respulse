export default function ajaxInvite() {
    const forms = document.querySelectorAll(".js-invite");

    forms.forEach(function(item) {
        item.addEventListener("submit", function(event) {
            event.stopPropagation();
            event.preventDefault();

            const src = item.getAttribute("action");
            // const method = item.querySelector("input[name=_method]").value;
            // const csrfField = item.querySelector("input[name=_token]").value;
            const data = new FormData(item);

            actionAjaxInvite(src, data);
        });
    });
}

async function actionAjaxInvite(src, data) {
    let response = await fetch(src, {
        method: 'POST',
        body: data
    });
    
    if (response.ok) {
        let json = await response.json();
        if(json && json.status == 'ok') {
            const blockMessage = document.querySelector(".js-modal-result-send-invite");
            const blockMessageText = blockMessage.querySelector("p");
            blockMessage.classList.remove("d-none");
            blockMessageText.innerHTML = json.message;

            if( "data" in json) {
                const trInvite = document.createElement("tr");
                const tdInviteEmail = document.createElement("td");
                const tdInviteCode = document.createElement("td");
                const tdInviteStatus = document.createElement("td");
                const divInviteStatus = document.createElement("td");
                const spanInviteStatus = document.createElement("span");
                spanInviteStatus.classList.add("circle");
                tdInviteEmail.innerHTML = json.data.email;
                tdInviteCode.innerHTML = json.data.code;
                divInviteStatus.classList.add("d-flex");
                divInviteStatus.classList.add("align-items-center");

                if(json.data.response.status) {
                    spanInviteStatus.classList.add("bg-success");
                    divInviteStatus.append(spanInviteStatus);
                    divInviteStatus.append("Активировали");
                } else {
                    spanInviteStatus.classList.add("bg-danger");
                    divInviteStatus.append(spanInviteStatus);
                    divInviteStatus.append("Не активировали");
                }

                tdInviteStatus.append(divInviteStatus);

                trInvite.append(tdInviteEmail);
                trInvite.append(tdInviteCode);
                trInvite.append(tdInviteStatus);

                const tableInvite = document.querySelector(".js-table-invite");
                if(tableInvite) {
                    tableInvite.append(trInvite);
                }
            }

        } else {
            const blockMessage = document.querySelector(".js-modal-result-send-invite");
            const blockMessageText = blockMessage.querySelector("p");
            blockMessage.classList.remove("d-none");
            blockMessageText.innerHTML = json.message;
        }
    } else {
        alert("Ошибка HTTP: " + response.status);
    }
    
}