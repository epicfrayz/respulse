import dayjs from 'dayjs';
import dayjs_utc from 'dayjs/plugin/utc';

function bossTimer() {
    dayjs.extend(dayjs_utc);
    const timers = document.querySelectorAll(".js-timer");

    timers.forEach(function(item) {
        initTimer(item);
    });

}

function initTimer(item) {
    // const endTime = new Date(item.dataset.date);
    const endTime = dayjs(item.dataset.date);
    const timeStr = item.dataset.date;
    const isActive = item.dataset.active;
    
    if(timeStr != 0) {

        const localEndTime = convertUtcToLocalDate(endTime);
        
        const timeinterval = setInterval(function(){
            const time = getTimeRemaining(localEndTime);

            // Удаляем интервал
            // если время вышло
            if(!time.isActive || !isActive){  
                clearInterval(timeinterval);
                offTimer(item, true);
            } else {
                item.innerHTML = time.hours + ":" + time.minutes + ":" + time.seconds;
            }

        },1000);

        const blockText = item.closest(".js-container-boss").querySelector(".js-timer-text");
        const blockTimer = convertUtcToLocalDate(endTime);
        // const blockTimerHours = blockTimer.getHours() < 10 ? ("0" + blockTimer.getHours()) : blockTimer.getHours();
        // const blockTimerMinutes = blockTimer.getMinutes() < 10 ? ("0" + blockTimer.getMinutes()) : blockTimer.getMinutes();
        // const blockTimerSeconds = blockTimer.getSeconds() < 10 ? ("0" + blockTimer.getSeconds()) : blockTimer.getSeconds();
        const blockTimerHours = blockTimer.hour() < 10 ? ("0" + blockTimer.hour()) : blockTimer.hour();
        const blockTimerMinutes = blockTimer.minute() < 10 ? ("0" + blockTimer.minute()) : blockTimer.minute();
        const blockTimerSeconds = blockTimer.second() < 10 ? ("0" + blockTimer.second()) : blockTimer.second();
        blockText.innerHTML = blockTimerHours + ":" + blockTimerMinutes + ":" + blockTimerSeconds;
        
    } else {
        offTimer(item, false);
    }
}

function offTimer(item, isPaused = false) {
    // чистим таймер
    item.innerHTML = "00:00:00";
    
    const wrapper = item.closest(".js-container-boss");
    if(wrapper) {
        // Убираем активный класс
        wrapper.classList.remove("component-table__row_selected");
        if(isPaused) {
            wrapper.classList.add("component-table__row_paused");
        }
        // убираем в конец списка
        // wrapper.style.order = "9999999999999999";
    }
}






function getTimeRemaining(endtime){
    const now = dayjs();
    const target = dayjs(endtime);
				let isActive = true;

    if (target.isBefore(now)) {
        return {  
            'hours': "00",  
            'minutes': "00",  
            'seconds': "00",
            'isActive': false
        };
    }

    const diff = target.diff(now, 'second');
    if(diff <= 0) {
        isActive = false;
    }
    let hours = Math.floor(diff / 3600);
    let minutes = Math.floor((diff % 3600) / 60);
    let seconds = diff % 60;
    if(hours < 10) {
        hours = "0" + hours;
    }
    if(minutes < 10) {
        minutes = "0" + minutes;
    }
    if(seconds < 10) {
        seconds = "0" + seconds;
    }

    return {  
        'hours': hours,  
        'minutes': minutes,  
        'seconds': seconds,
        'isActive': true
    };  
    /*
    let isActive = true;

    var t = Date.parse(endtime) - Date.parse(new Date());  
    var seconds = Math.floor( (t/1000) % 60 );  
    if(seconds < 0) {
        isActive = false;
    }
    seconds = (seconds < 10) ? "0" + seconds : seconds;
    var minutes = Math.floor( (t/1000/60) % 60 );
    minutes = (minutes < 10) ? "0"+minutes : minutes;
    var hours = Math.floor( (t/(1000*60*60)) % 24 );
    hours = (hours < 10) ? "0"+hours : hours;
    // var days = Math.floor( t/(1000*60*60*24) );
    return {  
    //  'total': t,  
    //  'days': days,  
     'hours': hours,  
     'minutes': minutes,  
     'seconds': seconds,
     'isActive': isActive
    };  
    */
}

/**
 * format date - 2025-04-14 07:29:46
 */
function convertUtcToLocalDate(date) {
    return date.utc(true).local();
    /*
    return new Date(Date.UTC( 
        date.getFullYear(), 
        date.getMonth(), 
        date.getDate(), 
        date.getHours(), 
        date.getMinutes(), 
    ));
    */
}



export {bossTimer, initTimer}; 