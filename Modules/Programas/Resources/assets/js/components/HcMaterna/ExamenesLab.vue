<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <b>{{  title }}</b>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class=pa-0>
            <v-data-table dense
                :headers="headers"
                :items="form[formProp]"
                disable-sort
                disable-filtering
                disable-pagination
                hide-default-footer
                fixed-header
                height="300px"
            >
                <template v-slot:[`item.Resultado`]="{ item, index }" >
                    <input
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`${formProp}.${index}.Resultado`)
                        }"
                        v-model="item.Resultado"
                    >
                </template>
                <template v-slot:[`item.Fecha`]="{ item, index }" >
                    <input
                        type="date"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`${formProp}.${index}.Fecha`)
                        }"
                        v-model="item.Fecha"
                    >
                </template>
                <template v-slot:[`item.NoRealizado`]="{ item, index }" >
                    <input
                        type="checkbox"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`${formProp}.${index}.NoRealizado`)
                        }"
                        v-model="item.NoRealizado"
                    >
                </template>
                <template v-slot:[`item.NoAplica`]="{ item, index }" >
                    <input
                        type="checkbox"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`${formProp}.${index}.NoAplica`)
                        }"
                        v-model="item.NoAplica"
                    >
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        form: {
            type: Object,
            required: true
        },
        formProp: {
            type: String,
            required: true
        }
    },

    data() {
        return {
            title: 'Examenes de Laboratorio',

            examenOpciones: [
                { value: 0 , text: 'Sin Examen' },
                { value: 1 , text: 'Normal' },
                { value: 2 , text: 'Patologico' },
            ],

            headers: [
                { text: 'Codigo', value: 'Codigo' },
                { text: 'Descripcion', value: 'Descripcion' },
                { text: 'Resultado', value: 'Resultado', align: 'center' },
                { text: 'Fecha', value: 'Fecha', width: 120, align: 'center' },
                { text: 'NR', value: 'NoRealizado', width: 60, align: 'center' },
                { text: 'NA', value: 'NoAplica', width: 60, align: 'center' },
            ],
        }
    }
}
</script>

<style scoped>
    .input-cell {
        width: 100% !important;
        outline: 0 !important;

        text-align-last:center !important;
    }

    .input-cell:focus {
        border: solid;
        border-width: 1px !important;
        border-color: #2B81D6 !important
    }

    .input-invalid {
        border: solid;
        border-width: 1px !important;
        border-color: red !important
    }
</style>
