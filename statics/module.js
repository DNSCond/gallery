// ToLocaleTime
export class ToLocaleTime extends HTMLTimeElement {
    #calendar;

    static get observedAttributes() {
        return ['datetime'];
    }

    constructor() {
        super();
        this.calendar = 'gregory';
    }

    attributeChangedCallback(_name, _oldValue, newValue) {
        this.setLocaleTime(this.parseDT(newValue));
    }

    get calendar() {
        return this.#calendar;
    }

    set calendar(calendar) {
        if (Intl.supportedValuesOf('calendar').includes(calendar)) {
            this.#calendar = calendar;
        }
    }

    setLocaleTime(temporal) {
        // noinspection JSCheckFunctionSignatures
        const text = temporal?.toLocaleString(undefined, {calendar: this.#calendar});
        if (text) {
            let temporalTimeType = null;
            this.textContent = text;
            if (temporal instanceof Temporal.ZonedDateTime) temporalTimeType = "ZonedDateTime"
            else if (temporal instanceof Temporal.Instant) temporalTimeType = "Instant"
            else if (temporal instanceof Temporal.PlainTime) temporalTimeType = "PlainTime"
            else if (temporal instanceof Temporal.PlainDate) temporalTimeType = "PlainDate"
            else if (temporal instanceof Temporal.PlainDateTime) temporalTimeType = "PlainDateTime"
            else if (temporal instanceof Temporal.PlainMonthDay) temporalTimeType = "PlainMonthDay"
            else if (temporal instanceof Temporal.PlainYearMonth) temporalTimeType = "PlainYearMonth"

            if (temporalTimeType) {
                this.setAttribute('data-time-type', temporalTimeType);
                this.setAttribute('data-time-types', {
                    'ZonedDateTime': 'YMDHISNZ',
                    'PlainDateTime': 'YMDHISN-',
                    'PlainDate': 'YMD-----',
                    'PlainTime': '---HISN-',
                    'Instant': '------N-',
                    'PlainYearMonth': 'YM------',
                    'PlainMonthDay': '-MD-----',
                }[temporalTimeType] ?? '-');
            }
        }
    }

    parseDT(dt) {
        dt = `${dt}`;
        const month = this.#parseMonth(dt), calendar = this.#calendar;
        if (month) {
            if (month.position >= dt.length) {
                return new Temporal.PlainYearMonth(month.year, month.month, calendar);
            }
        }
        const date = this.#parseDate(dt);
        if (date) return new Temporal.PlainDate(date.year, date.month, date.date, calendar);
        const yearless = this.#parseYearless(dt);
        if (yearless) return new Temporal.PlainMonthDay(yearless.month, yearless.date, calendar);
        return null;
    }

    #parseMonth(dt) {
        const yearStr = /^\d+/.exec(dt);
        if (yearStr?.[0]?.length >= 4) {
            const year = +yearStr[0];
            if (!(year > 0)) return undefined;
            dt = dt.slice(yearStr[0].length);
            if (dt[0] === '-') {
                const monthStr = /^-(\d+)/.exec(dt);
                if (monthStr?.[1]?.length === 2) {
                    const month = +monthStr[1];
                    if (month >= 1 && month <= 12) {
                        return {year, month, position: yearStr[0].length + 1 + 2};
                    }
                }
            }
        }
    }

    #parseDate(dt) {
        const TemporalMonth = this.#parseMonth(dt);
        if (TemporalMonth) {
            const {year, month, position} = TemporalMonth;
            let maxdays;
            {
                if (month === 1 || month === 3 || month === 5 || month === 7
                    || month === 8 || month === 10 || month === 12) maxdays = 31;
                if (month === 4 || month === 6 || month === 9 || month === 11) maxdays = 30;
                if (month === 2) maxdays = (year % 400 === 0 || (year % 4 === 0 && year % 100 !== 0)) ? 29 : 28;
                if (typeof maxdays !== 'number') {
                    console.error(year, month, position, maxdays);
                    throw Error('MaxDays is undefined');
                }
            }
            dt = dt.slice(position);
            if (dt[0] === '-') {
                const dateStr = /^-(\d+)/.exec(dt);
                if (dateStr?.[1]?.length === 2) {
                    const date = +dateStr[1];
                    if (date >= 1 && date <= maxdays) {
                        return {year, month, date, position: position + 1 + dateStr[1].length};
                    }
                }
            }
        }
    }

    #parseYearless(dt) {
        const len = /^-*/.exec(dt)?.[0]?.length;
        if (len === 2 || len === 0) {
            dt = dt.slice(len);
            const monthStr = /^(\d+)/.exec(dt);
            if (monthStr?.[1]?.length === 2) {
                const month = +monthStr[1];
                if (month >= 1 && month <= 12) {
                    // return {month, position: len + 1};
                    let maxdays, position = monthStr?.[1]?.length;
                    {
                        const year = 2024;
                        if (month === 1 || month === 3 || month === 5 || month === 7
                            || month === 8 || month === 10 || month === 12) maxdays = 31;
                        if (month === 4 || month === 6 || month === 9 || month === 11) maxdays = 30;
                        if (month === 2) maxdays = (year % 400 === 0 || (year % 4 === 0 && year % 100 !== 0)) ? 29 : 28;
                        if (typeof maxdays !== 'number') throw Error('MaxDays is undefined');
                    }
                    dt = dt.slice(position);
                    if (dt[0] === '-') {
                        const dateStr = /^-(\d+)/.exec(dt);
                        if (dateStr?.[1]?.length === 2) {
                            const date = +dateStr[1];
                            if (date >= 1 && date <= maxdays) {
                                return {month, date, position: position + 1 + dateStr[1].length};
                            }
                        }
                    }
                }
            }
        }
    }
}

customElements.define('locale-time', ToLocaleTime, {extends: 'time'});

// export class BinaryReader {#readableStream; constructor(readableStream) {this.readableStream = readableStream;}}
// const datasourceTypesArray = ['json'], datasourceTypes = new Set();
// export class JDB extends toStringTag('JDBQuery') { #dataSource; #dataSourceType; constructor(dataSource, dstype) {
// super(); this.#dataSource = dataSource; if (datasourceTypes.has(dstype)) this.#dataSourceType = dstype;
// else throw TypeError('only datasource Types ' + datasourceTypesArray.join(',\x20') + ' are supported'); }
// get [Symbol.toStringTag]() { return "JDB"; } select(what, from) { } }
// export class JDBQuery extends toStringTag('JDBQuery') { #jdb; #returnees; #queryCommands = Array(); constructor(jdb,
// returnees) { super(); this.#jdb = jdb; this.#returnees = returnees; } where(func) { this.#queryCommands.push({type:
// 'where', func}); } order(func) { this.#queryCommands.push({type: 'where', func}); } } export function toStringTag(stringtag) {
// const funct = function () { }, value = `${stringtag}`; Object.defineProperty(funct.prototype, Symbol.toStringTag, {
// configurable: true, value, }); return funct; }
