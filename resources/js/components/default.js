async  function ajaxDeadBoss(form, bossId, indexServer) {
    const src = form.getAttribute("action");
    const data = new FormData(form);
    data.append("bossId", bossId);
    data.append("indexServer", indexServer);

    
    if(data.get("dateDead")) {
        const localDateDead = new Date( data.get("dateDead") );
        data.append("utcDateDead", localDateDead.toISOString());
    }
    
    if(data.get("dateResp")) {
        const localDateResp = new Date( data.get("dateResp") );
        if(localDateResp) {
            data.append("utcDateResp", localDateResp.toISOString());
        }
    }
    
    let response = await fetch(src, {
        method: 'POST',
        // headers: {
        //     'Content-Type': 'application/json;charset=utf-8'
        // },
        // body: JSON.stringify(user)
        body: data
    });


    if (response.ok) {
        let json = await response.json();
        // updateItemBoss(bossId, indexServer, json.dateRespawnBoss, json.order);
    } else {
        alert("Ошибка HTTP: " + response.status);
    }
}

export {ajaxDeadBoss}