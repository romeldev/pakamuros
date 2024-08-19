/**
 * Convierte un objeto en una cadena de consulta URL codificada.
 *
 * @function
 * @memberof Object.prototype
 * @name toQuery
 * @returns {string} Una cadena de consulta URL codificada que representa el objeto.
 * @this {Object} El objeto al que se aplicará el método.
 * @example
 * var obj = { key: 'value', number: 123, array: [1, 2, 3] };
 * var queryString = obj.toQuery();
 * console.log(queryString); // "key=value&number=123&array=1&array=2&array=3"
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
                // delete that[key];
                that[key] = '';
            }
        });
        return Object.keys(that).map(function (key) {
            return encodeURIComponent(key) + '=' + encodeURIComponent(that[key])
        }).join('&')
    }
});

/**
 * Extiende el prototipo del objeto Object añadiendo un método formatQuery.
 * Este método recorre las propiedades del objeto y convierte las cadenas que representan números en tipos de datos numéricos.
 * Además, si una propiedad es un array, se aplica el método formatQuery de forma recursiva a ese array.
 * @function
 * @memberof Object.prototype
 * @returns {Object} - El objeto con las cadenas convertidas en números y los arrays formateados.
 * @example
 * const obj = {
 *   age: '25',
 *   amount: '100',
 *   items: ['1', '2', '3']
 * };
 * const formattedObj = obj.formatQuery();
 * // formattedObj ahora tiene las propiedades 'age' y 'amount' como números y el array 'items' formateado.
 */
Object.defineProperty(Object.prototype, 'formatQuery', {
    value: function () {
        let that = this;
        // console.log('init', that)
        for (let key in that) {
            if (that[key] == null) continue;
            if (typeof that[key] == 'string') {
                let format = that[key].tryToFormat();
                // console.log(that[key], format, typeof format)
                that[key] = format;
            }
            if (Array.isArray(that[key])) {
                that[key] = that[key].formatQuery();
            }
        }
        // console.log('end', that)
        return that
    }
})

/**
 * Extiende el prototipo del objeto Array añadiendo un método formatQuery.
 * Este método recorre el array y convierte las cadenas que representan números en tipos de datos numéricos.
 * Además, si un elemento del array es otro array, se aplica el método formatQuery de forma recursiva a ese array interno.
 * @function
 * @memberof Array.prototype
 * @returns {Array} - Un nuevo array con las cadenas convertidas en números y los arrays formateados.
 * @example
 * const arr = ['1', '2', ['3', '4']];
 * const formattedArr = arr.formatQuery();
 * // formattedArr ahora tiene los elementos '1' y '2' como números y el array interno ['3', '4'] formateado.
 */
Object.defineProperty(Array.prototype, 'formatQuery', {
    value: function () {
        let that = this;
        return that.map((item) => {
            if (item == null || item == undefined) return item;
            if (typeof item == 'string') {
                item = item.tryToFormat();
            }
            if (Array.isArray(item)) {
                item = item.formatQuery();
            }
            return item;
        })
    }
})

/**
 * Extiende el prototipo del objeto Array añadiendo un método matchValues.
 * Este método verifica si todos los elementos del array actual están presentes en otro array (target).
 * @function
 * @memberof Array.prototype
 * @param {Array} target - El array con el que se comparan los valores del array actual.
 * @returns {boolean} - true si todos los elementos del array actual están presentes en el array target, false en caso contrario.
 * @example
 * const arr = [1, 2, 3];
 * const targetArray = [2, 3];
 * const isMatch = arr.matchValues(targetArray);
 * // isMatch es true porque los elementos 2 y 3 del array actual están presentes en targetArray.
 */
Object.defineProperty(Array.prototype, 'matchValues', {
    value: function (target) {
        let that = this;
        return that.every((item) => {
            return target.includes(item)
        })
    }
})

/**
 * Extiende el prototipo del objeto String añadiendo un método toObject.
 * Este método convierte una cadena de consulta en formato de URL en un objeto JavaScript.
 * @function
 * @memberof String.prototype
 * @returns {Object} - Un objeto con las claves y valores extraídos de la cadena de consulta.
 * @example
 * const queryString = 'name=John&age=30&interests=sports,music';
 * const queryObject = queryString.toObject();
 * // queryObject es { name: 'John', age: '30', interests: ['sports', 'music'] }
 */
Object.defineProperty(String.prototype, 'toObject', {
    value: function () {
        var that = this;
        var obj = {};
        that.split('&').forEach(function (keyValue) {
            var key = keyValue.split('=')[0];
            var value = decodeURIComponent(keyValue.split('=')[1]);
            if (value.includes(',')) {
                value = value.split(',').map((item) => item.tryToFormat());
            }
            obj[key] = value;
        });
        return obj;
    }
})

/**
 * Extiende el prototipo del objeto String añadiendo un método matchQuery.
 * Este método compara dos cadenas de consulta en formato de URL y verifica si tienen las mismas claves y valores.
 * @function
 * @memberof String.prototype
 * @param {string} target - La cadena de consulta con la que se compara la cadena actual.
 * @returns {boolean} - true si las cadenas de consulta tienen las mismas claves y valores, false en caso contrario.
 * @example
 * const queryString1 = 'name=John&age=30&interests=sports,music';
 * const queryString2 = 'name=John&age=30&interests=music,sports';
 * const isMatch = queryString1.matchQuery(queryString2);
 * // isMatch es true porque ambas cadenas tienen las mismas claves y valores, aunque en un orden diferente.
 */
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
 * Extiende el prototipo del objeto String añadiendo un método tryToNumber.
 * Este método intenta convertir la cadena en un número. Si la conversión es exitosa, devuelve el número;
 * de lo contrario, devuelve la cadena original.
 * @function
 * @memberof String.prototype
 * @returns {number|string|null} - El número si la conversión es exitosa, la cadena original si no se puede convertir, o null si la cadena es nula o indefinida.
 * @example
 * const numericString = '42';
 * const nonNumericString = 'hello';
 * const emptyString = '';
 * const nullString = null;
 * const numericResult = numericString.tryToNumber();
 * // numericResult es 42, una conversión exitosa.
 * const nonNumericResult = nonNumericString.tryToNumber();
 * // nonNumericResult es 'hello', no se puede convertir a número.
 * const emptyResult = emptyString.tryToNumber();
 * // emptyResult es '', la cadena vacía.
 * const nullResult = nullString.tryToNumber();
 * // nullResult es null, la cadena es nula.
 */
Object.defineProperty(String.prototype, 'tryToNumber', {
    value: function () {
        let that = this;
        if (that == '') return '';
        if (that == null || that == undefined) return null;
        number = Number(that);
        if (isNaN(number)) return that.toString();
        return number;
    }
})

Object.defineProperty(String.prototype, 'tryToBoolean', {
    value: function () {
        let that = this;
        // if (that == null || that == undefined) return null;
        isBool = that.toLowerCase() == 'true' || that.toLowerCase() == 'false';
        if (!isBool) return that.toString();
        return that.toLowerCase() == 'true';
    }
})

Object.defineProperty(String.prototype, 'tryToFormat', {
    value: function () {
        let that = this;
        let nullval = that.depureEmpty();
        if (nullval === null) return null;
        let number = that.tryToNumber();
        if (typeof number == 'number' && number.toString().length == that.length) return number;
        let boolean = that.tryToBoolean();
        if (typeof boolean == 'boolean') return boolean;
        // if (that === '') return null;
        return that.toString();
    }
})

/**
 * Extiende el prototipo del objeto Object añadiendo un método fillMatch.
 * Este método rellena las propiedades del objeto actual con los valores correspondientes del objeto proporcionado,
 * solo si las propiedades del objeto proporcionado no son nulas o indefinidas.
 * @function
 * @memberof Object.prototype
 * @param {Object} value - El objeto del cual se tomarán los valores para llenar las propiedades del objeto actual.
 * @returns {Object} - El objeto actual con las propiedades llenadas con los valores del objeto proporcionado.
 * @example
 * const obj1 = { name: 'John', age: null, city: 'New York' };
 * const obj2 = { age: 30, city: 'Los Angeles' };
 * const filledObj = obj1.fillMatch(obj2);
 * // filledObj es { name: 'John', age: 30, city: 'New York' }
 */
Object.defineProperty(Object.prototype, 'fillMatch', {
    value: function (value, ignoreVoid = false) {
        for (let key in this) {
            if (this.hasOwnProperty(key)
                && value.hasOwnProperty(key)
                && (ignoreVoid ? (value[key] !== null && value[key] !== undefined) : true)
                ) {
                this[key] = value[key];
            }
        }
        return this;
    }
})

/**
 * Elimina las propiedades del objeto actual que son undefined, null o una cadena vacía.
 * Si se pasa el modo estricto como true, también elimina las propiedades que son arrays vacíos.
 *
 * @param {boolean} strict - Indica si se debe eliminar también las propiedades que son arrays vacíos.
 * @returns {Object} - Devuelve un nuevo objeto sin las propiedades vacías.
 */
Object.defineProperty(Object.prototype, 'depureEmpty', {
    value: function (strict) {
        let that = { ...this };
        for (let key in this) {
            if (!this.hasOwnProperty(key)) continue;
            if (this[key] === undefined
                || this[key] === null
                || this[key] === ''
                || (strict ? Array.isArray(this[key]) && this[key].length == 0 : false)
            ) {
                delete that[key];
            }
        }
        return that;
    }
});

Object.defineProperty(String.prototype, 'depureEmpty', {
    value: function () {
        let that = this;
        if (that.length === 0 || that === null || that === undefined) return null;
        return that.toString();
    }
})
