<template>
    <v-card flat width="100%">
        <v-card-title class="justify-center d-block">
            <p class="text-center text-muted mb-0 mt-2">
                Disponible para instalaciones con el script Docker desde Setiembre 2024
            </p>
            <div class="text-center mt-2">
                <v-btn @click.prevent="start()" :loading="form.busy">Iniciar Proceso</v-btn>
            </div>
            <p class="text-center text-muted mb-0 mt-2">Versión actual: <span>{{ version }}</span></p>
            <!-- <p class="text-right mb-0 mt-2"><a
                    href="https://gitlab.com/b.mendoza/facturadorpro3/-/wikis/Script-Update-Docker" class="text-info"
                    target="BLANK">Actualización alternativa con script</a></p>
            <p class="text-right mb-0 mt-2">
                <v-tooltip content="Instalaciones anteriores de Mayo 2020" placement="top">
                    <a href="https://gitlab.com/b.mendoza/facturadorpro3/-/wikis/config-auto-update" class="text-info"
                        target="BLANK">Configuación para disponer de actualiciones automáticas</a>
                </v-tooltip>
            </p> -->
        </v-card-title>
        <v-card-text>
            <v-container style="max-width: 70vw">
                <v-timeline align-top :dense="$vuetify.breakpoint.smAndDown">
                    <v-timeline-item v-for="(event, k) in form.events" :key="k" fill-dot :icon="event.icon">
                        <v-card flat>
                            <h4 :class="`headline font-weight-light ${event.color}--text`">
                                {{ event.title }}
                            </h4>
                            <v-progress-linear v-if="event.loading" indeterminate color="primary"></v-progress-linear>
                            <span v-if="event.status" v-html="event.content"></span>
                            <span v-else class="red--text">
                                <v-icon color="error">mdi-alert-octagram-outline</v-icon> {{ event.error }}
                            </span>
                        </v-card>
                    </v-timeline-item>
                    <v-timeline-item v-if="form.updated" color="success" fill-dot
                        icon="mdi-check-underline-circle-outline">
                        <v-card flat>
                            <h4 :class="`headline font-weight-light success--text`">
                                Actualización completada
                            </h4>
                            <span>La actualización se ha completado con éxito</span>
                        </v-card>
                    </v-timeline-item>
                </v-timeline>
            </v-container>
        </v-card-text>
    </v-card>
</template>
<script>
export default {
    data() {
        return {
            headers: null,
            resource: 'soporte/auto-update',
            form: new Form({
                events: [],
                updated: false,
                branch: null
            }),
            version: '',
        }
    },
    created() {
        this.getVersion()
    },
    methods: {
        async start() {
            let { isConfirmed } = await Swal.fire({
                title: "¿Está seguro de querer actualizar el sistema?",
                text: "Esta acción no se puede revertir",
                icon: 'question',
                showDenyButton: true,
                confirmButtonText: "SI, ACTUALIZAR!",
                denyButtonText: "CANCELAR",
            });
            if (!isConfirmed) return;
            this.form.clear()
            this.form.reset();
            this.getBranch();
        },
        async getVersion() {
            try {
                let { data } = await this.form.get(`/${this.resource}/version`)
                if (data !== '') {
                    this.version = data
                }
            } catch (error) {
                this.$toast2('error', error)
            }
        },
        async getBranch() {
            let event = {
                title: 'Obteniendo rama del repositorio',
                icon: 'mdi-git',
                loading: true,
                content: '',
                error: null,
                status: true,
                color: 'primary',
            }
            this.form.events.push(event);
            try {
                let { data } = await this.form.get(`/${this.resource}/branch`)
                if (data !== '') {
                    event.content = data;
                    this.form.branch = data;
                    this.execPull()
                }
            } catch (error) {
                event.error = error.response.data.message
                event.status = false
            } finally {
                event.loading = false
            }
        },
        async execPull() {
            let event = {
                title: 'Descargando actualización',
                icon: 'mdi-download',
                loading: true,
                content: '',
                error: null,
                status: true,
                color: 'primary',
            }
            this.form.events.push(event)
            try {
                let { data } = await this.form.get(`/${this.resource}/pull/${this.form.branch}`)
                if (data !== '') {
                    event.content = data
                    if (data.includes('Already up to date.') === true) {
                        event.content = 'Ya cuenta con la última versión disponible'
                    } else {
                        this.execComposer()
                    }
                }
            } catch (error) {
                event.error = error.response.data.message
                event.status = false
            } finally {
                event.loading = false
            }
        },
        async execComposer() {
            let event = {
                title: 'Actualizando dependencias',
                icon: 'mdi-package-up',
                loading: true,
                content: '',
                error: null,
                status: true,
                color: 'primary',
            }
            this.form.events.push(event)
            try {
                let { data } = await this.form.get(`/${this.resource}/composer/install`)
                if (data !== '') {
                    event.content = data
                    this.execArtisanMigrate()
                }
            } catch (error) {
                event.error = error.response.data.message
                event.status = false
            } finally {
                event.loading = false
            }
        },
        async execArtisanMigrate() {
            let event = {
                title: 'Ejecutando migraciones',
                icon: 'mdi-database',
                loading: true,
                content: '',
                error: null,
                status: true,
                color: 'primary',
            }
            this.form.events.push(event)
            try {
                let { data } = await this.form.get(`/${this.resource}/artisan/migrate`)
                if (data !== '') {
                    event.content = data
                    this.execArtisanClear()
                }
            } catch (error) {
                event.error = error.response.data.message
                event.status = false
            } finally {
                event.loading = false
            }
        },
        execArtisanMigrateTenant() {
            axios.get(`/${this.resource}/artisan/migrate/tenant`)
                .then(response => {
                    if (response.data !== '') {
                        this.artisan.tenancy_migrate.content = response.data
                        this.artisan.tenancy_migrate.percent = 100
                        if (response.status === 200) {
                            this.artisan.tenancy_migrate.status = 'success'
                            this.execArtisanClear()
                        }
                    }
                }).catch(error => {
                    this.artisan.tenancy_migrate.percent = 0
                    this.artisan.tenancy_migrate.error = error
                    this.artisan.tenancy_migrate.status = false
                    console.log(error)
                })
        },
        async execArtisanClear() {
            let event = {
                title: 'Limpiando caché',
                icon: 'mdi-broom',
                loading: true,
                content: '',
                error: null,
                status: true,
                color: 'primary',
            }
            this.form.events.push(event)
            try {
                let { data } = await this.form.get(`/${this.resource}/artisan/clear`)
                if (data !== '') {
                    event.content = data
                    this.form.updated = true
                }
            } catch (error) {
                event.error = error.response.data.message
                event.status = false
            } finally {
                event.loading = false
            }
        }
    }
}
</script>
