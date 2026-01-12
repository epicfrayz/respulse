import './bootstrap';
import dayjs from 'dayjs';
import dayjs_utc from 'dayjs/plugin/utc';
import * as bootstrap from 'bootstrap'
import {ajaxDeadBoss} from './components/default.js';
import bossSearch from './components/boss-search.js';
import ajaxInvite from './components/ajax-invite.js';
import {bossTimer, initTimer} from './components/boss-timer.js';


document.addEventListener('DOMContentLoaded', function() {
    dayjs.extend(dayjs_utc);
    bossSearch();
    ajaxInvite();
    bossTimer();

    modalBossMore('modal-boss-more');
    modalHistory('modal-boss-histories');
    modalRewrite('modal-boss-rewrite');
    modalSimulationDate('modal-boss-simulation-date');
    

    // timer();
    ajaxBossRewrite();
    clickBoss();
    clickBossBtns();
});

window.timerNotificationManager = {
    addNotification: function(title, description) {
        const notificationElement = document.createElement("div");
        notificationElement.classList.add("notification__element");

        const notificationTitle = document.createElement("span");
        notificationTitle.classList.add("notification__title");
        notificationTitle.innerHTML = title;


        const notificationDescription = document.createElement("p");
        notificationDescription.classList.add("notification__description");
        notificationDescription.innerHTML = description;

        notificationElement.append(notificationTitle);
        notificationElement.append(notificationDescription);

        const notificationWrapper = document.querySelector(".js-block-notification");
        notificationWrapper.prepend(notificationElement);
        

        setTimeout(() => {
            notificationElement.remove();
        }, 6000);
    }
}







function ajaxBossRewrite() {
    const forms = document.querySelectorAll(".js-form-boss-rewrite");

    forms.forEach(function(item) {
        item.addEventListener("submit", function(event) {
            event.stopPropagation();
            event.preventDefault();

            const formData = new FormData(item);
            const bossId = formData.get("bossId");
            const indexServer = formData.get("indexServer");

            ajaxDeadBoss(item, bossId, indexServer);

            const modal = bootstrap.Modal.getInstance(document.getElementById('modal-boss-rewrite'));
            modal.hide();
            
            
            
            // // Смещение временной зоны
            // const timeZoneOffset = localDate.getUTCDate();
            // // отметка в UTC-0
            // const utc = Date.UTC(
            //     localDate.getUTCFullYear(), 
            //     localDate.getUTCMonth(), 
            //     localDate.getUTCDay() + 1, 
            //     localDate.getUTCHours(), 
            //     localDate.getUTCMinutes(), 
            //     localDate.getUTCSeconds()
            // );
            // const utcDate = new Date(utc - (timeZoneOffset * 3600000));
            
            
            

        });
    });
}







function clickBoss() {
    const bosses = document.querySelectorAll(".js-container-boss");
    bosses.forEach(function(item) {
        item.addEventListener("click", function(event) {
            // event.stopPropagation();
            // event.preventDefault();

            const input = document.querySelector("input[name='boss[]'][value='"+ item.dataset.id +"']");
            if(input) {
                input.checked = !input.checked;
                item.classList.toggle("component-table__row_selected");      
            }      
        });

        const input = item.querySelector("input[name='boss[]']");
        if(input) {
            input.addEventListener("input", (event) => {
                event.preventDefault();
                input.checked = !input.checked;
                if(item.classList.contains("component-table__row_selected")) {
                    item.classList.add("component-table__row_selected");  
                } else {
                    item.classList.remove("component-table__row_selected");  
                }
            });

        }
    });
}

function clickBossBtns() {
    const bosses = document.querySelectorAll(".js-container-boss");
    const btnClear = document.querySelector(".js-btn-boss-clear");

    if(btnClear) {
        btnClear.addEventListener("click", function(event) {
            event.stopPropagation();
            event.preventDefault();

            const form = event.target.closest('form');
            const bossIdClear = btnClear.dataset.moreBossId;
            const indexServerClear = btnClear.dataset.moreBossIndexServer;

            if(form) {
                ajaxDeadBoss(form, bossIdClear, indexServerClear);

                const modal = bootstrap.Modal.getInstance(document.getElementById('modal-boss-more'));
                modal.hide();
            }
        });
    }

    bosses.forEach(function(item) {
        const bossId = item.dataset.bossId;
        const indexServer = item.dataset.indexServer;
        const timerId = item.dataset.timerId;

        const btnDead = item.querySelector(".js-btn-boss-dead");
        const btnRewrite = item.querySelector(".js-btn-boss-rewrite");

        if(btnDead) {
            btnDead.addEventListener("click", function(event) {
                event.stopPropagation();
                event.preventDefault();

                
                const form = event.target.closest('form');
                if(form) {
                    ajaxDeadBoss(form, bossId, indexServer);
                }       
            });
        }

        // if(btnRewrite) {
        //     btnRewrite.addEventListener("click", function(event) {
        //         event.stopPropagation();
        //         event.preventDefault();

        //         const form = event.target.closest('form');
        //         if(form) {
        //             ajaxDeadBoss(form, bossId);
        //         }
     
        //     });
        // }
    });
    
}

function updateItemBoss(bossId, serverIndex, date, order) {
    if(bossId) {
        const container = document.querySelector(".js-container-boss[data-boss-id='"+ bossId +"'][data-index-server='"+ serverIndex +"']");
        container.classList.add("component-table__row_selected");
        container.classList.remove("component-table__row_paused");
        container.style.order = order ? order : "9999999999999999";
        const timer = container.querySelector(".js-timer");
        // timer.dataset.active = 1;

        const clsTimer = timer.classList;
        const newTimerElement = document.createElement("div");
        newTimerElement.className = clsTimer;
        newTimerElement.dataset.date = date;
        newTimerElement.dataset.active = 1;

        timer.replaceWith(newTimerElement);

        initTimer(newTimerElement);
    }
}

function modalBossMore(id) {
    const modalTimerMore = document.getElementById(id);
    if(modalTimerMore) {
        modalTimerMore.addEventListener('show.bs.modal', (event) => {
            const button = event.relatedTarget;
            const moreBossId = button.getAttribute('data-more-boss-id');
            const moreBossIndexServer = button.getAttribute('data-more-boss-index-server');

            const btnClear = modalTimerMore.querySelector('.js-btn-boss-clear');
            if(btnClear) {
                btnClear.dataset.moreBossId = moreBossId;
                btnClear.dataset.moreBossIndexServer = moreBossIndexServer;
            }


            
            const btnHistory = modalTimerMore.querySelector('button[data-bs-target="#modal-boss-histories"]');
            if(btnHistory) {
                btnHistory.dataset.moreBossId = moreBossId;
                btnHistory.dataset.moreBossIndexServer = moreBossIndexServer;
            }

            const btnSimulation = modalTimerMore.querySelector('button[data-bs-target="#modal-boss-simulation-date"]');
            if(btnSimulation) {
                btnSimulation.dataset.moreBossId = moreBossId;
                btnSimulation.dataset.moreBossIndexServer = moreBossIndexServer;
            }

            const btnRewrite = modalTimerMore.querySelector('button[data-bs-target="#modal-boss-rewrite"]');
            if(btnRewrite) {
                btnRewrite.dataset.moreBossId = moreBossId;
                btnRewrite.dataset.moreBossIndexServer = moreBossIndexServer;
            }


            var result = globalAppData.timerItems.filter(function(el){
                if(el.bossId == moreBossId && el.indexServer == moreBossIndexServer) {
                    return true;
                }
                return false;
            });
            const moreData = result[0];

            const moreImage = document.querySelector('.js-more-image');
            if(moreImage) {
                moreImage.src = moreData.image;
            }

            const moreName = document.querySelector('.js-more-name');
            if(moreName) {
                moreName.innerHTML = moreData.name;
            }

            const moreDateLast = document.querySelector('.js-more-boss-last-date');
            if(moreDateLast && moreData.datetime) {
                var dateMoreDateLast = dayjs(moreData.datetime);
                moreDateLast.innerHTML = dateMoreDateLast.utc(true).local().format('YYYY.MM.DD HH:mm:ss');
            } else {
                moreDateLast.innerHTML = "-";
            }

            const moreDateOld = document.querySelector('.js-more-boss-old-date');
            if(moreDateOld && moreData.histories.length) {
                let jsonOldData = JSON.parse(moreData.histories[0].old_data);
                var dateMoreDateOld = dayjs(jsonOldData.respawn);
                moreDateOld.innerHTML = dateMoreDateOld.utc(true).local().format('YYYY.MM.DD HH:mm:ss');
            }  else {
                moreDateOld.innerHTML = "-";
            }

            const moreDateRespawn = document.querySelector('.js-more-boss-respawn-date');
            if(moreDateRespawn) {
                moreDateRespawn.innerHTML = moreData.respawn;
            }

        });
        modalTimerMore.addEventListener('hide.bs.modal', () => {});
    }
}

function modalHistory(id) {
    const modalHistory = document.getElementById(id);
    if(modalHistory) {
        modalHistory.addEventListener('show.bs.modal', (event) => {
            const button = event.relatedTarget;
            const moreBossId = button.getAttribute('data-more-boss-id');
            const moreBossIndexServer = button.getAttribute('data-more-boss-index-server');

            let result = [];

            const idBlock = button.getAttribute('data-select-index-server');
            if(idBlock == "all") {
                result = globalAppData.timerItems;
            } else {
                result = searchTimerItem(moreBossId, moreBossIndexServer);
            }

            if(result) {
                // const moreData = result[0];
                const modalContents = modalHistory.querySelector('.modal-body ul');
                let htmlListHistory = "";
                result.forEach(function(resultItem) {
                    resultItem.histories.forEach(function(item) {
                        const oldDataObj = JSON.parse(item.old_data);
                        const newDateObj = JSON.parse(item.new_data);

                        const createWrite = dayjs(item.created_at);
                        const oldWrite = dayjs(oldDataObj.respawn).utc(true).local().format('YYYY.MM.DD HH:mm:ss');
                        const newWrite = dayjs(newDateObj.respawn).utc(true).local().format('YYYY.MM.DD HH:mm:ss');
                        // console.log(createWrite.utc(true).local().format('YYYY.MM.DD HH:mm:ss'));
                        htmlListHistory += (
                            "<li>"+ 
                            createWrite.utc(true).local().format('YYYY.MM.DD HH:mm:ss') + 
                            ": пользователь " +
                            ("<span>"+ item.userName +"</span>") +
                            " изменил время респавна " +
                            resultItem.name + "("+ resultItem.indexServer +")" +
                            " с <span>" +
                            oldWrite +
                            "</span> на <span>" +
                            newWrite +
                            "</span></li>"
                        );
                    });
                });
                modalContents.innerHTML = htmlListHistory;

                
                
                
            }
        });
        modalHistory.addEventListener('hide.bs.modal', () => {
            const ulContents = modalHistory.querySelectorAll('.modal-body ul');
            ulContents.innerHTML = "";
        });
    }
}

function modalRewrite(id) {
    // Добавляет id босса в форму для обновления даты смерти
    const modalRewrite = document.getElementById(id);
    if(modalRewrite) {
        modalRewrite.addEventListener('show.bs.modal', (event) => {
            const button = event.relatedTarget;
            const moreBossId = button.getAttribute('data-more-boss-id');
            const moreBossIndexServer = button.getAttribute('data-more-boss-index-server');
            
            const formInputBossId = modalRewrite.querySelector('input[name="bossId"]');
            formInputBossId.value = moreBossId;
            const formInputIndexServer = modalRewrite.querySelector('input[name="indexServer"]');
            formInputIndexServer.value = moreBossIndexServer;
        });
        modalRewrite.addEventListener('hide.bs.modal', (event) => {
            const dateDead = modalRewrite.querySelector('input[name="dateDead"]');
            const dateResp = modalRewrite.querySelector('input[name="dateResp"]');
            dateDead.value = "";
            dateResp.value = "";
        });
    }
}

function modalSimulationDate(id) {
    const modalSimulationDate = document.getElementById(id);
    if(modalSimulationDate) {
        modalSimulationDate.addEventListener('show.bs.modal', (event) => {
            const limitDate = 4;
            const fallibilitySeconds = 0;

            const button = event.relatedTarget;
            const moreBossId = button.getAttribute('data-more-boss-id');
            const moreBossIndexServer = button.getAttribute('data-more-boss-index-server');

            const result = searchTimerItem(moreBossId, moreBossIndexServer);
            // console.log(result);

            if( result ) {
                const moreData = result[0];
                const dateRespawn = dayjs(moreData.datetime);
                const strRespawn = moreData.respawn;
                // let lastDateRespawn = dateRespawn;
                const wordsRespawn = strRespawn.split(':');

                let respawnHours = 0;
                let respawnMinutes = 0;
                let respawnSeconds = 0;
                if( wordsRespawn[0] ) {
                    respawnHours = parseInt(wordsRespawn[0]);
                }
                if( wordsRespawn[1] ) {
                    respawnMinutes = parseInt(wordsRespawn[1]);
                }
                if( wordsRespawn[2] ) {
                    respawnSeconds = parseInt(wordsRespawn[2]);
                }

                let simulationDate = [];
                for(let i = 1; i <= limitDate; i++) {
                    const tmpdateRespawn = dateRespawn
                        .add((respawnHours*i), 'hour')
                        .add(respawnMinutes*i, 'minute')
                        .add(respawnSeconds*i, 'second');
                    simulationDate.push(tmpdateRespawn.utc(true).local().format('YYYY.MM.DD HH:mm:ss'));
                }

                const blockContent = modalSimulationDate.querySelector('.modal-body .js-modal-boss-simulation-date-content');
                let htmlBlocks = document.createElement("div");
                htmlBlocks.className = "block-simulation";
                simulationDate.forEach(function(el, index) {
                    // const htmlForm = document.createElement("div");
                    // htmlForm.className = "block-simulation";

                    const htmlWrapper = document.createElement("div");
                    htmlWrapper.className = "block-simulation__item";


                    const htmlButton = document.createElement("button");
                    htmlButton.type = "button";
                    htmlButton.innerHTML = "Выбрать";
                    htmlButton.className = "btn-main js-simulation-select";
                    htmlButton.dataset.date = el;//el.toLocaleString();


                    const htmlText = document.createElement("div");
                    htmlText.innerHTML = el;
                    
                    htmlText.className = "block-simulation__text";

                    htmlWrapper.append(htmlText);
                    htmlWrapper.append(htmlButton);
                    // htmlForm.append(htmlWrapper);

                    htmlBlocks.append( htmlWrapper );
                });

                blockContent.innerHTML = "";
                blockContent.append( htmlBlocks );

                initSelecButton(blockContent, moreBossId, moreBossIndexServer);
            }
        });
        modalSimulationDate.addEventListener('hide.bs.modal', () => {
        });
    }
}

function initSelecButton(wrapper, bossId, indexServer) {
    if(wrapper) {
        const btns = wrapper.querySelectorAll(".js-simulation-select");
        if(btns) {
            btns.forEach(function(btn) {

                btn.addEventListener("click", function(event) {
                    const form = event.target.closest("form");
                    form.querySelector("input[name='dateResp']").value = event.target.dataset.date;
                    ajaxDeadBoss(form, bossId, indexServer);

                    // console.log("initSelecButton");
                    const modal2 = bootstrap.Modal.getInstance(document.getElementById('modal-boss-simulation-date'));
                    modal2.hide();
                });
                
            });
        }
    }
}

function searchTimerItem(id, indexServer) {
    return globalAppData.timerItems.filter(function(el){
        if(el.bossId == id && el.indexServer == indexServer) {
            return true;
        }
        return false;
    });
}
