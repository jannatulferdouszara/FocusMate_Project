
let selectedTime = 25 * 60;
let secondsLeft = selectedTime;
let timerInterval = null;

const timerText = document.getElementById('timer');
const hoursInput = document.getElementById('focusHours');
const minutesInput = document.getElementById('focusMinutes');
const setButton = document.getElementById('setTimer');

function showTime() {
    if (!timerText) return;

    const hours = Math.floor(secondsLeft / 3600);
    const minutes = Math.floor((secondsLeft % 3600) / 60);
    const seconds = secondsLeft % 60;

    timerText.textContent =
        String(hours).padStart(2, '0') + ':' +
        String(minutes).padStart(2, '0') + ':' +
        String(seconds).padStart(2, '0');
}


function setTimer() {
    const hours = Number(hoursInput.value);
    const minutes = Number(minutesInput.value);

    if (
        !Number.isInteger(hours) ||
        !Number.isInteger(minutes) ||
        hours < 0 || hours > 12 ||
        minutes < 0 || minutes > 59
    ) {
        alert('Enter a valid hour and minute.');
        return;
    }

    const totalSeconds = (hours * 3600) + (minutes * 60);

    if (totalSeconds <= 0) {
        alert('Please set at least 1 minute.');
        return;
    }

    clearInterval(timerInterval);
    timerInterval = null;

    selectedTime = totalSeconds;
    secondsLeft = selectedTime;

    showTime();
}

// Start
function startTimer() {
    if (timerInterval !== null) return;

    timerInterval = setInterval(() => {
        secondsLeft--;
        showTime();

        if (secondsLeft <= 0) {
            clearInterval(timerInterval);
            timerInterval = null;

            alert('Focus session complete! Take a short break.');
        }
    }, 1000);
}

// Reset
function resetTimer() {
    clearInterval(timerInterval);
    timerInterval = null;

    secondsLeft = selectedTime;
    showTime();
}

setButton?.addEventListener('click', setTimer);

document.getElementById('timerStart')
    ?.addEventListener('click', startTimer);

document.getElementById('timerReset')
    ?.addEventListener('click', resetTimer);

showTime();