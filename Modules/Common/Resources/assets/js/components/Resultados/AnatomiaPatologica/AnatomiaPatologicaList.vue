<template>
    <AtencionFilesList :title="title" :icon="icon" :readMode="readMode" :loading="loading" :items="itemsComputed"
        @click:crud="$emit('click:crud', $event)" ref="list" />
</template>

<script>
export default {
    props: {
        readMode: { type: Boolean, default: false },
        loading: { type: Boolean, default: false },
        items: { type: Array, default: () => [] },
        idPuntoCarga: { type: Number, required: true },
    },
    data: () => ({
        icon: "mdi-biohazard",
        title: "ANATOMIA PATOLOGICA",
    }),
    computed:{
        itemsComputed(){
            return this.items.filter(x => x.IdPuntoCarga == this.idPuntoCarga)
        }
    },
    methods: {
        getData(IdCuenta) {
            this.$refs.list.getData(IdCuenta, this.idPuntoCarga)
        }
    }
}
</script>

<style></style>
