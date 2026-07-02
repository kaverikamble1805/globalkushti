const daysEl = document.getElementById("days");
const hoursEl = document.getElementById("hours");
const minsEl = document.getElementById("mins");
const secondsEl = document.getElementById("seconds");

const newYears = "16 nov 2023";

function countdown() {
    const newYearsDate = new Date(newYears);
    const currentDate = new Date();

    const totalSeconds = (newYearsDate - currentDate) / 1000;

    const days = Math.floor(totalSeconds / 3600 / 24);
    const hours = Math.floor(totalSeconds / 3600) % 24;
    const mins = Math.floor(totalSeconds / 60) % 60;
    const seconds = Math.floor(totalSeconds) % 60;

    daysEl.innerHTML = days;
    hoursEl.innerHTML = formatTime(hours);
    minsEl.innerHTML = formatTime(mins);
    secondsEl.innerHTML = formatTime(seconds);
}

function formatTime(time) {
    return time < 10 ? `0${time}` : time;
}

// initial call
countdown();
setInterval(countdown, 1000);



// const daysEl = document.getElementById("days");
// const hoursEl = document.getElementById("hours");
// const minsEl = document.getElementById("mins");
// const secondsEl = document.getElementById("seconds");

// // ⚠️ Set FUTURE match date & time
// const matchDate = "16 Nov 2026 18:00:00";

// function countdown() {
//     const targetDate = new Date(matchDate).getTime();
//     const now = new Date().getTime();
//     const difference = targetDate - now;

//     // If match time reached
//     if (difference <= 0) {
//         daysEl.textContent = "00";
//         hoursEl.textContent = "00";
//         minsEl.textContent = "00";
//         secondsEl.textContent = "00";
//         clearInterval(timer);
//         return;
//     }

//     const days = Math.floor(difference / (1000 * 60 * 60 * 24));
//     const hours = Math.floor(
//         (difference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)
//     );
//     const minutes = Math.floor(
//         (difference % (1000 * 60 * 60)) / (1000 * 60)
//     );
//     const seconds = Math.floor(
//         (difference % (1000 * 60)) / 1000
//     );

//     daysEl.textContent = formatTime(days);
//     hoursEl.textContent = formatTime(hours);
//     minsEl.textContent = formatTime(minutes);
//     secondsEl.textContent = formatTime(seconds);
// }

// function formatTime(time) {
//     return time < 10 ? "0" + time : time;
// }

// // Initial call
// countdown();
// const timer = setInterval(countdown, 1000);
