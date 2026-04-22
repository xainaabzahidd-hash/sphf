let timers = {};

export function debounce(key, callback, delay = 1500) {
    if (timers[key]) {
        clearTimeout(timers[key]);
    }

    timers[key] = setTimeout(() => {
        callback();
        timers[key];
    }, delay);
}


// let timers = {};

// export function debounce(key, callback, delay = 1000) {
//     if (typeof callback !== "function") {
//         console.warn(`Debounce: callback for key "${key}" is not a function!`);
//         return;
//     }

//     if (timers[key]) {
//         clearTimeout(timers[key]);
//     }

//     timers[key] = setTimeout(() => {
//         callback();
//         timers[key] = null; // clear timer after execution
//     }, delay);
// }