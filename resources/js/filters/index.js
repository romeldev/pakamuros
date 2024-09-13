import Vue from 'vue'

Vue.filter('textcut', function(value, size) {
    if(!value) return ''
    if( value.length > size) return value.substring(0, size-3)+'...'
    return value
})

Vue.filter('capital', function(value, size) {
    return value.charAt(0).toUpperCase() + value.slice(1);
})

Vue.filter('upper', function(value, size) {
    return value.toUpperCase();
})

Vue.filter('decimal', function(value, size=2) {
    return parseFloat(value).toFixed(size)
})

Vue.filter('calEdadYYYYMMDD', function(date) {
    return date
})


Vue.filter('breakline', function(value) {
    return value!==null? value.replace(/\n/g, '<br>'): ''
})

Vue.filter('capitalize', function(value) {

    if (value) {
        return value.toLowerCase().split(' ').map(word => {
            return word.charAt(0).toUpperCase() + word.slice(1);
          }).join(' ');
    }else return '';

})

Vue.filter('truncateByWords', function(text, limit) {

    if( text == null || text.length== 0) return '';
    let words = text.split(' ');
    let truncatedText = words.slice(0, limit).join(' ');
    if (words.length > limit) {
        truncatedText += '...';
    }
    return truncatedText;
    
})
