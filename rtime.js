// Temporary?
const timezone = Temporal.Now.timeZoneId();
const untilOptions = {smallestUnit: 'minutes', largestUnit: 'years'};

class RTime extends HTMLTimeElement {
    static observedAttributes = ['datetime'];

    attributeChangedCallback(_name, _oldValue, newValue) {
        if (newValue) {
            let timeValue = Date.parse(newValue);
            if (Number.isNaN(timeValue)) return;
            timeValue = Temporal.Instant.fromEpochMilliseconds(timeValue);
            timeValue = timeValue.toZonedDateTimeISO(timezone).until(
                Temporal.Now.zonedDateTimeISO(timezone), untilOptions);
            const text = timeValue.toLocaleString();
            this.textContent = text + ' ago';
        }
    }
}

customElements.define('r-time', RTime, {extends: 'time'});
const e = document.getElementsByTagName('tbody')[0];
Array.from(e.children).sort((le, ri) => {
    const leTime = le.querySelector('time')?.dateTime,
        riTime = ri.querySelector('time')?.dateTime;
    if (leTime && riTime) {
        const r = Date.parse(leTime) - Date.parse(riTime);
        return -r;
    } else if (leTime) {
        return -1;
    } else if (riTime) {
        return +1;
    } else return 0;
}).forEach(each => e.append(each));
