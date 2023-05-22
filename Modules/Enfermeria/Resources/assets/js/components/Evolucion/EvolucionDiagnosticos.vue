<template>
    <v-card outlined>
        <v-card-text>
            <!-- filtro -->
            <v-row>
                <v-col cols="12" sm="6">
                     <v-autocomplete dense outlined
                        v-model="NandaDominio"
                        :items="meta.NandaDominios"
                        label="Dominio"
                        item-value="IdDominio"
                        item-text="Nombre"
                        hide-details="auto"
                        return-object
                        @change="() => {
                            NandaClase = null
                            NandaDiagnostico = null
                        }"
                    ></v-autocomplete>
                </v-col>

                <v-col cols="12" sm="6">
                     <v-autocomplete dense outlined
                        v-model="NandaClase"
                        :items="_clases"
                        label="Clase"
                        item-value="IdClase"
                        item-text="Nombre"
                        hide-details="auto"
                        return-object
                        @change="() => {
                            NandaDiagnostico = null
                        }"
                    ></v-autocomplete>
                </v-col>

                <v-col cols="12">
                     <v-autocomplete dense outlined
                        v-model="NandaDiagnostico"
                        :items="_diagnosticos"
                        label="Diagnostico"
                        item-value="IdDiagnostico"
                        item-text="Nombre"
                        hide-details="auto"
                        return-object
                        append-outer-icon="mdi-plus"
                        @click:append-outer="addItem"
                    ></v-autocomplete>
                </v-col>
            </v-row>

            <!-- list -->
            <v-row>
                <v-col cols="12">
                    <v-data-table dense
                        :headers="headers"
                        :items="items"

                        disable-filtering
                        disable-pagination
                        disable-sort
                        hide-default-footer
                    >
                        <template v-slot:[`item.actions`]="{ item, index }">
                            <v-btn icon small @click="removeItem(item, index)">
                                <v-icon>mdi-close</v-icon>
                            </v-btn>
                        </template>                         
                    </v-data-table>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        meta: { type: Object },
        items: { type: Array, default: ()=> [] },
    },

    data() {
        return {
            NandaDominio: null,
            NandaClase: null,
            NandaDiagnostico: null,

            // items: [],

            headers: [
                { value: 'Dominio', text: 'Dominio' },
                { value: 'Clase', text: 'Clase' },
                { value: 'Diagnostico', text: 'Diagnostico' },
                { value: 'actions', text: '' },
            ]
        }
    },

    computed: {
        _clases() {
            return this.meta.NandaClases.filter(clase => clase.IdDominio == this.NandaDominio?.IdDominio)
        },

        _diagnosticos() {
            return this.meta.NandaDiagnosticos.filter(diagnostico => diagnostico.IdClase == this.NandaClase?.IdClase)
        }
    },

    methods: {
        addItem() {
            if(this.NandaDiagnostico == null) {
                this.$toast('warning', 'Seleccione un diagnostico')
                return
            }

            const itemFound = this.items.find(item => item.IdDiagnostico == this.NandaDiagnostico.IdDiagnostico)
            if(itemFound){
                this.$toast('warning', 'El diagnostico ya existe')
                return
            }

            const Clase = this.meta.NandaClases.find(clase => clase.IdClase == this.NandaDiagnostico.IdClase)

            const Dominio = this.meta.NandaDominios.find(dominio => dominio.IdDominio == Clase.IdDominio)

            this.items.push({
                IdDiagnostico: this.NandaDiagnostico.IdDiagnostico,
                Diagnostico: this.NandaDiagnostico.Nombre,
                Clase: Clase?.Nombre,
                Dominio: Dominio?.Nombre,
            })
            this.$emit('update:items', this.items)

            // this.NandaDominio = null
            // this.NandaClase = null
            // this.NandaDiagnostico = null
        },

        removeItem(item, index) {
            this.items.splice(index, 1)
            this.$emit('update:items', this.items)
        }
    }
}
</script>

<style>

</style>
