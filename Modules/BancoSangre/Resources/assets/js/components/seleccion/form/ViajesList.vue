<template>
    <div>
        <ViajeForm @add="valueCmp.push($event)"></ViajeForm>
        <v-data-table dense :headers="viajesHeader" :items="valueCmp" class="elevation-1" disable-sort disable-pagination
            disable-filtering hide-default-footer>
            <template #item.action="{ item, index }">
                <v-btn icon small title="Eliminar" @click="removeTable(item, index)">
                    <v-icon small color="error">mdi-delete</v-icon>
                </v-btn>
            </template>
            <template #item.Permanencia="{ item, index }">
                <span>{{ item.valorPermanencia }}</span>
                <span>{{ item.Permanencia }}</span>
            </template>
        </v-data-table>
    </div>
</template>
<script>
import ViajeForm from "./ViajeForm.vue";
export default {
    props: {
        value: { type: Array, default: () => [] },
        readonly: { type: Boolean, default: false },
    },
    components: {
        ViajeForm,
    },
    data: () => ({
        viajesHeader: [
            { value: "Lugar", text: "Lugar", align: 'center' },
            { value: "Permanencia", text: "Permanencia", align: 'center' },
            { value: "FechaViaje", text: "Fecha", align: 'center' },
            { value: "action", text: "Acciones", width: "1rem", align: 'center' },
        ],
    }),
    computed: {
        valueCmp: {
            get() {
                return this.value;
            },
            set(val) {
                this.$emit('input', val);
            }
        }
    },
    methods: {
        removeTable(item, index) {
            this.valueCmp.splice(index, 1);
        },
    }
}
</script>

<style></style>
