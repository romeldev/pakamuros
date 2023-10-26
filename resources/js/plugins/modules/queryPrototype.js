/**
 * @return Object to query string
 */
Object.defineProperty(Object.prototype, 'toQuery', {
    value: function () {
        var that = this;
        //remove null and undefined or empty array values
        Object.keys(that).forEach(function (key) {
            if (that[key] == null
                || that[key] == undefined
                || that[key] == ''
                || (Array.isArray(that[key]) && that[key].length == 0)) {
                delete that[key];
            }
        });
        return Object.keys(that).map(function (key) {
            return encodeURIComponent(key) + '=' + encodeURIComponent(that[key])
        }).join('&')
    }
});

Object.defineProperty(Object.prototype, 'formatQuery', {
    value: function () {
        let that = this;
        for (let key in that) {
            if (that[key] == null) continue;
            if (typeof that[key] == 'string') {
                that[key] = that[key].tryToNumber();
            }
            if (Array.isArray(that[key])) {
                that[key] = that[key].formatQuery();
            }
        }
        return that
    }
})

Object.defineProperty(Array.prototype, 'formatQuery', {
    value: function () {
        let that = this;
        return that.map((item) => {
            if (item == null || item == undefined) return item;
            if (typeof item == 'string') {
                item = item.tryToNumber();
            }
            if (Array.isArray(item)) {
                item = item.formatQuery();
            }
            return item;
        })
    }
})

Object.defineProperty(Array.prototype, 'matchValues', {
    value: function (target) {
        let that = this;
        return that.every((item) => {
            return target.includes(item)
        })
    }
})

/**
 * @return Query string to object
 */
Object.defineProperty(String.prototype, 'toObject', {
    value: function () {
        var that = this;
        var obj = {};
        that.split('&').forEach(function (keyValue) {
            var key = keyValue.split('=')[0];
            var value = decodeURIComponent(keyValue.split('=')[1]);
            if (value.includes(',')) {
                value = value.split(',').map((item) => item.tryToNumber());
            }
            obj[key] = value;
        });
        return obj;
    }
})

Object.defineProperty(String.prototype, 'matchQuery', {
    value: function (target) {
        let that = this.toObject()
        let thatTarget = target.toObject()
        let thatKeys = Object.keys(that)
        let targetKeys = Object.keys(thatTarget)
        let matchThat = thatKeys.every((key) => {
            if (!targetKeys.includes(key)) return false;
            if (Array.isArray(that[key])) {
                return that[key].matchValues(thatTarget[key])
            }
            return that[key] == thatTarget[key]
        })
        let matchTarget = targetKeys.every((key) => {
            if (!thatKeys.includes(key)) return false;
            if (Array.isArray(thatTarget[key])) {
                return thatTarget[key].matchValues(that[key])
            }
            return that[key] == thatTarget[key]
        })
        return matchThat && matchTarget
    }
})

/**
 * @return try to parse string to Number
 */
Object.defineProperty(String.prototype, 'tryToNumber', {
    value: function () {
        let that = this;
        // if(that == null || that == undefined || that == '') return null;
        number = Number(that);
        if (isNaN(number)) return this.toString();
        return number;
    }
})

Object.defineProperty(Object.prototype, 'fillMatch', {
    value: function (value) {
        let that = this;
        for (let key in value) {
            if (that[key] != null) {
                that[key] = value[key];
            }
        }
        return that;
    }
})
