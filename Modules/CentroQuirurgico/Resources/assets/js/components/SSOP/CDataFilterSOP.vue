<template>
    <v-card class="elevation-0">
        <v-card-title>
            <VueIcon :icon="iconTag" :color="iconColor" class="mr-2" />
            
            <b>{{ textTag }}</b>

            <!-- Botón con solo ícono "más", alineado junto al título -->
            <v-btn small icon color="primary" class="ml-1" @click="emitCrudEvent"
                v-if="crud && $emit('click:create')">
                <v-icon>mdi-plus</v-icon>
            </v-btn>

            <!-- Slot adicional si se desea agregar más elementos al header -->
            <slot name="footer.append"></slot>
        </v-card-title>

        <v-divider class="ma-0"></v-divider>

        <v-card-text>
            <template v-if="seeMoreCmp">
                <v-row dense>
                    <slot name="body.append"></slot>

                    <!-- <v-col cols="2" sm="2" md="1" class="text-left">
                        <v-btn color="primary" @click="$emit('click:search')" fab small title="BUSCAR"
                            :loading="loading">
                            <v-icon>mdi-magnify</v-icon>
                        </v-btn>
                    </v-col> -->
                </v-row>
            </template>
        </v-card-text>
    </v-card>
</template>
  


<script>
export default {
    props: {
        clearable: { type: Boolean, default: false, },
        crud: { type: Boolean, default: false, },
        filter: { type: Boolean, default: false, },
        iconColor: { type: String, default: null },
        iconTag: { type: String, required: true, },
        textTag: { type: String, required: true, },
        value: { type: Boolean, default: null },
        loading: { type: Boolean, default: false },
    },
    data: () => ({
        seeMore: true,
    }),
    computed: {
        seeMoreCmp: {
            get() {
                // return this.isNotNull(this.value) ? this.value : this.seeMore;
                return true;
            },
            set(value) {
                this.seeMore = value;
                this.$emit('input', value);
            }
        }
    },
    methods: {
        clickSeeMore() {
            this.seeMoreCmp = !this.seeMoreCmp;
        },
        clickClean() {
            this.$router.replace({
                name: this.$route.name,
                query: {},
            })
            this.$emit('click:clean');
        },
        emitCrudEvent() {
            console.log('Emitido desde CDataFilter'); // Verificación en consola
            this.$emit('click:crud', { action: 'create', item: {} });
        }
    },
}
</script>
