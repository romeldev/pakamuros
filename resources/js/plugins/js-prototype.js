/**
 * Define the chunk method in the prototype of an array
 * that returns an array with arrays of the given size.
 *
 * @param chunkSize {Integer} Size of every group
 */
 Object.defineProperty(Array.prototype, 'chunk', {
    value: function(chunkSize) {
        var that = this;
        return Array(Math.ceil(that.length/chunkSize)).fill().map(function(_,i){
            return that.slice(i*chunkSize,i*chunkSize+chunkSize);
        });
    }
});
/**
 * Define the divide method in the prototype of an array
 * that returns an array with arrays of two colums.
 *
 */
 Object.defineProperty(Array.prototype, 'divide', {
    value: function() {
        var that = this;
        var total = [];
        var count_records = that.length;
        var table_one = that.slice(0,count_records / 2 + 0.5);
        var table_two = that.slice(count_records / 2 + 0.5,count_records);
        if (table_one.length > 0) {
            total.push(table_one);
        }
        if (table_two.length > 0) {
            total.push(table_two);
        }
        return total;
    }
});
