import store from '@/config/store/'
export default {
    CAN: (clave, accion) => {
        const ObPermissions = store.getters.GET_ITEMS;
        accion = accion == 'A' ? 'Agregar' : accion == 'M' ? 'Modificar' : accion == 'E' ? 'Eliminar' : accion == 'C' ? 'Consultar' : accion;
        return ObPermissions.some(item => item.ClaveItem === clave && item[accion]);
        // var _return = false;
        // for (var i = 0; i < ObPermissions.length; i++) {
        //     if (ObPermissions[i].ClaveItem === clave && ObPermissions[i][accion]) {
        //         _return = true;
        //         break;
        //     }
        // }
        // return _return;
    },
    REPORT: (clave) => {
        const report_permissions = store.getters.GET_REPORT_PERMISSIONS;
        return report_permissions.some(item => item.IdMenuReporte === clave.toUpperCase());
        // var _return = false;
        // for (var i = 0; i < report_permissions.length; i++) {
        //     if (report_permissions[i].IdMenuReporte === clave.toUpperCase()) {
        //         _return = true;
        //         break;
        //     }
        // }
        // return _return;
    }
}
