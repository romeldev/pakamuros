<template>
    <fieldset class="border-none">
        <legend class="full-width">
            <v-row dense no-gutters justify="space-between">
                <v-col cols="auto">
                    <v-chip small label outlined>
                        <VueIcon :icon="iconTag" />
                        {{ textTag }}
                    </v-chip>
                    <template v-if="filter">
                        <v-btn class="font-weight-bold font-custom control-label" :color="see_more ? 'error' : 'primary'"
                            small text @click="clickSeeMore">
                            <strong> {{ see_more ? "- Ocultar" : "+ Ver filtros" }}
                            </strong>
                        </v-btn>
                        <v-btn color="primary" @click="$emit('click:search')" fab x-small title="BUSCAR">
                            <v-icon>mdi-magnify</v-icon>
                        </v-btn>
                    </template>
                </v-col>
                <template v-if="crud">
                    <slot name="crud">
                        <v-col cols="auto">
                            <v-spacer></v-spacer>
                            <v-btn color="primary" small outlined @click="$emit('click:create')">
                                <v-icon left>mdi-plus</v-icon>
                                Nuevo
                            </v-btn>
                        </v-col>
                    </slot>
                </template>

            </v-row>
        </legend>
        <template v-if="see_more">
            <v-row class="mt-2" dense>
                <slot name="body.prepend">
                </slot>
                <!-- <slot name="date-filter">
                    <v-col cols="12" sm="3">
                        <v-text-field label="Buscar" outlined dense hide-details="auto"></v-text-field>
                    </v-col>
                </slot> -->
                <slot name="body.append">
                </slot>
                <!-- <v-col cols="12" sm="auto" class="text-right">
                    <v-btn color="primary" @click="$emit('click:search')" outlined><v-icon
                            left>mdi-magnify</v-icon>Buscar</v-btn>
                </v-col> -->
            </v-row>
            <!-- <v-row class="mt-2" dense no-gutters justify="space-between">
                <v-col cols="12" sm="auto" class="text-right">
                    <v-btn color="primary" small @click="$emit('click:search')"><v-icon
                            left>mdi-magnify</v-icon>Buscar</v-btn>
                </v-col>
            </v-row> -->
        </template>
    </fieldset>
</template>

<script>
export default {
    props: {
        iconTag: {
            type: String,
            required: true,
        },
        textTag: {
            type: String,
            required: true,
        },
        filter: {
            type: Boolean,
            default: false,
        },
        crud: {
            type: Boolean,
            default: false,
        },

    },
    data: () => ({
        see_more: false,
    }),
    methods: {
        clickSeeMore() {
            this.see_more = !this.see_more;
        },
    },
}
</script>
