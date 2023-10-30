<template>
    <v-tabs vertical>
        <v-tab v-for="(item, key) in items" :key="key">
            <v-icon left>mdi-calendar</v-icon>
            {{ item.Fecha }}
        </v-tab>
    </v-tabs>
</template>

<script>
export default {
    data() {
        return {
            items: [
                { IdControl: 7, Fecha: '01-07-2023' },
                { IdControl: 6, Fecha: '01-06-2023' },
                { IdControl: 5, Fecha: '01-05-2023' },
                { IdControl: 4, Fecha: '01-04-2023' },
                { IdControl: 3, Fecha: '01-03-2023' },
                { IdControl: 2, Fecha: '01-02-2023' },
                { IdControl: 1, Fecha: '01-01-2023' },
            ]
        }
    }
}
</script>

<style>

</style>