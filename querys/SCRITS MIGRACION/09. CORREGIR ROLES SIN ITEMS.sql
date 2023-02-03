ALTER PROCEDURE [dbo].[RolesItemsSeleccionarGruposPorUsuario]
(
@lIdUsuario int
)
AS

select distinct ListBarGrupos.IdListGrupo, ListBarGrupos.Clave
                 , ListBarGrupos.Texto , ListBarGrupos.Indice
             From
                 (((Empleados
                 left join UsuariosRoles on Empleados.IdEmpleado = UsuariosRoles.IdEmpleado)
                 left join RolesItems on UsuariosRoles.IdRol = RolesItems.IdRol)
                 left join ListBarItems on RolesItems.IdListItem = ListBarItems.IdListItem)
                 left join ListBarGrupos on ListBarGrupos.IdListGrupo = ListBarItems.IdListGrupo
             where Empleados.IdEmpleado = @lIdUsuario and ListBarGrupos.IdListGrupo IS NOT NULL
             order by ListBarGrupos.Indice asc
