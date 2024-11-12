<template>
    <div>
        <TramaJsonShow
            ref="TramaJsonShow"
        />

        <TramaJsonList
            ref="TramaJsonList"
            @click:show-trama="$refs.TramaJsonShow.open($event)"
        />
    </div>
</template>

<script>
import TramaJsonList from './TramaJsonList.vue'
import TramaJsonShow from './TramaJsonShow.vue'
export default {
    components: {
        TramaJsonList,
        TramaJsonShow,
    }
}
</script>

<style>

</style>