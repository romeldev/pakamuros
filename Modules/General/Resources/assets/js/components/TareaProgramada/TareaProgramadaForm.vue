<template>
    <CDataForm dialogWidth="40rem" :title="title" :loading="form.busy" :saving="form.busy" :showReqMssg="false"
        :dialog="dialog" :action="action" @click:close="closeForm()" @click:submit="submit">
        <template #title.prepend>
            <span >
                <v-icon left> {{ icon }} </v-icon> {{ title }}
            </span>
        </template>
        <template v-slot:body>
            <v-row>
                <v-col cols="12">
                    <v-autocomplete dense hide-details="auto" label="Tarea Programada" v-model="form.Class" item-text="name"
                        item-value="Class" :items="meta['commands']" :error-messages="form.errors.get('Class')"
                        :clearable="!readonly" :readonly="readonly" outlined>
                    </v-autocomplete>
                </v-col>
                <v-col cols="12" md="6">
                    <v-select dense hide-details="auto" label="Dia Ejecución" v-model="form.DiaEjecucion"
                        type="date" :items="meta['days']"  :error-messages="form.errors.get('DiaEjecucion')" :clearable="!readonly"
                        :readonly="readonly" outlined>
                    </v-select>
                </v-col>
                <v-col cols="12" md="6">
                    <v-text-field dense hide-details="auto" label="Hora Ejecución*" v-model="form.TiempoEjecucion"
                        type="time" :error-messages="form.errors.get('TiempoEjecucion')" :clearable="!readonly"
                        :readonly="readonly" outlined>
                    </v-text-field>
                </v-col>
                <v-col cols="12">
                    <CBuscadorEmpleado @selected="selected" :value="form.IdEmpleado" :label="'Empleado'" />
                </v-col>
                <v-col cols="12">
                    <v-textarea dense hide-details="auto" label="Mensaje" v-model="form.Output" rows="3" clearable
                        :error-messages="form.errors.get('Output')" :readonly="readonly" outlined>
                    </v-textarea>
                </v-col>
            </v-row>
        </template>
    </CDataForm>
</template>

<script>
import { mapActions, mapState } from "vuex";
export default {
    data: () => ({
        title: "TAREA PROGRAMADA",
        dialog: false,
        icon: "mdi-code-not-equal-variant",
        action: "create",
        apiUrl: "/general/tareas-programadas",
        srv_id: null,
        meta: [],
        form: new Form({
            id: null,
            Class: null,
            DiaEjecucion: null,
            TiempoEjecucion: null,
            Output: null,
            IdEmpleado: null,
            Empleado: null
        }),
    }),
    computed: {
        readonly() {
            return ['delete', 'watch'].includes(this.action);
        },
    },
    mounted() {
        this.geMeta();
    },
    methods: {
        clearForm() {
            this.form.reset();
            this.form.clear();
            this.form.errors.clear();
        },
        openForm(action = 'create', data) {
            this.action = action;
            this.dialog = true;
            if (data) {
                this.find(data.id);
                // this.form.fill(data);
            }
        },
        closeForm() {
            this.clearForm();
            this.dialog = false;
        },
        async submit() {
            try {
                if (this.action === 'delete' && !confirm("¿Está seguro de eliminar este registro?")) return;
                this.form.Output = null;
                let { data } = await this.form.req(this.apiUrl, this.action);
                this.$emit("event:success", data);
                this.$toast('success', "Operación realizada con éxito");
                this.closeForm();
            } catch (error) {
                this.$toast('error', error);
            }
        },
        async geMeta() {
            try {
                this.busy = true;
                let { FETCH } = providers;
                let fallback = (error) => { this.toast2("error", error) }
                let { data } = await FETCH['COMMON_V2']('/general/common', 'getMetaTareaProgramadaForm', fallback);
                this.meta = data;
            } catch (error) {
                this.toast2("error", error)
            } finally {
                this.busy = false;
            }
        },
        async find(id) {
            let { data } = await this.form.get(`${this.apiUrl}/${id}`);
            this.form.fill(data);
        },
        selected(IdEmpleado){
            this.form.IdEmpleado = IdEmpleado
            console.log(IdEmpleado)
        }

    },
}
</script>
<style scoped>
.rm-inputline>>> ::before,
::after {
    content: none !important;
}

.rm-inputline>>>.v-input__slot::after {
    content: none !important;
}
</style>
