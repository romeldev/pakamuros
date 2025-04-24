<template>
    <v-dialog
        v-model="dialog"
        scrollable width="900"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn fab dark x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12" class="d-flex justify-center">
                        <CorazonSvg 
                            @heart-part-click="addHeartPart"
                            :selectedParts="selectedParts"/>
                    </v-col>
                </v-row>
                <v-row class="d-flex justify-center" v-if="selectedParts.length > 0">
                    <!-- Tabla de partes seleccionadas -->
                    <v-col cols="12" sm="10" md="10">
                        <v-data-table disable-sort
                            :headers="tableHeaders"
                            :items="selectedParts"
                            hide-default-footer
                            disable-filtering
                            disable-pagination
                            class="elevation-2 rounded"
                            hide-details="auto"
                        >
                            <template v-slot:[`item.estado`]="{ item }">
                                    <template class="d-flex justify-center">
                                        <v-textarea class="mt-2 mb-n4" outlined rows="1" dense
                                            v-model="item.estado" auto-grow
                                            :readonly="readonly"
                                            :clearable="clearable"
                                            :error="form.errors.has(``)"
                                            :error-messages="form.errors.get(``)"
                                        ></v-textarea>
                                    </template>
                            </template>
                        </v-data-table>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary" v-if="action == 'create'" @click="onSubmit()" :loading="saving">
                    Crear
                </v-btn>
                <v-btn color="success" v-if="action == 'edit'" @click="onSubmit()" :loading="saving">
                    Actualizar
                </v-btn>
                <v-btn color="error" v-if="action == 'delete'" @click="onSubmit()" :loading="saving">
                    Eliminar
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import CorazonSvg from "../Ecocardiograma/CorazonSvg.vue";
export default {

    components: {
        CorazonSvg,
    },

    data() {
        return {
            icon: 'mdi-heart-cog',
            title: 'ECOCARDIOGRAMA',
            apiResource: '/topico/cardiologia/ecocardiograma',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdEcocardiograma: null,
                Cargo: null,
            }),

            selectedParts: [],
            tableHeaders: [
                { text: 'Parte del Corazón', value: 'nombre' },
                { text: 'Estado', value: 'estado', align: 'center', width: '350px' }
            ],

            action: null,
            loadingMeta: false,
            loadedMeta: false,
        };
    },

    computed: {
        readonly() {
            return ['delete', 'show'].includes(this.action)
        },
        clearable() {
            return ['create', 'edit'].includes(this.action)
        }
    },

    methods: {
        async open({ action, item = null }) {
        this.form.clear()
        this.form.reset()
        this.dialog = true
        this.action = action

        //   if (!this.loadedMeta) this.getMeta()

            if (action !== 'create') {
                const itemTemp = JSON.parse(JSON.stringify(item))
                this.form.fill(itemTemp)
                }
            },

        close() { //puede ser closeForm
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },
        addHeartPart(part) {
            // Evita duplicados
            if (!this.selectedParts.some(p => p.id === part.id)) {
                this.selectedParts.push({
                    id: part.id,
                    nombre: part.title,
                    estado: 'No evaluado'
                });
            }
        },
        updatePart(updatedPart) {
            // Puedes guardar los cambios o hacer algo con la parte actualizada
            console.log("Parte actualizada:", updatedPart);
        },
        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action == 'edit' ? 'PUT' : this.action == 'delete' ? 'DELETE' : 'POST'; 
                const url = method=='POST' ? `${this.apiResource}`: `${this.apiResource}/${this.form.IdEcocardiograma}`
                const { data } = await this.form.submit(method, url)

                if (this.action == 'create') {
                    this.$toast('success', 'Ecocardiograma Registrada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex, })
                } else if (this.action == 'edit') {
                    this.$toast('success', 'Ecocardiograma Actualizada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.itemIndex, })
                } else if (this.action == 'delete') {
                    this.$toast('info', 'Ecocardiograma Eliminada!');
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.itemIndex })
                }   
                this.close() // Asegúrate de cerrar el formulario después de la operación exitosa
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },
        onHeartClick(isActive) {
      console.log('Corazón clickeado:', isActive)
      // Tu lógica aquí
    }
    }
}
</script>

<style scoped>
/* Estilo para debug: resaltar áreas al pasar el mouse */
area:hover {
    opacity: 0.5;
}
</style>
