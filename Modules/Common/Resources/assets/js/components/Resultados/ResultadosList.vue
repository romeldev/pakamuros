<template>
    <AtencionFilesList :title="title" :icon="icon" :permissions="permissions" :loading="loading" :items="itemsComputed"
        :idCuenta="idCuenta" :idPuntoCarga="idPuntoCarga" @click:crud="$emit('click:crud', $event)" ref="list"
        @submited="getData()" />
</template>

<script>
export default {
    props: {
        permissions: { type: String, required: true },
        loading: { type: Boolean, default: false },
        items: { type: Array, default: () => [] },
        idCuenta: { type: String / Number, required: true },
        idPuntoCarga: { type: Number, required: true },
        title: { type: String, required: true },
        icon: { type: String, required: true },
    },
    computed: {
        itemsComputed() {
            return this.items.filter(x => x.IdPuntoCarga == this.idPuntoCarga)
        }
    },
    methods: {
        getData() {
            this.$refs.list.getData()
        }
    }
}
</script>

<style></style>
