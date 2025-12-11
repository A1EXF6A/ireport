<h2>Gestión de Estudiantes</h2>
<p>Click en los botones de la barra de herramientas del datagrid para realizar acciones CRUD.</p>

<table id="dg" title="Mis Estudiantes" class="easyui-datagrid" style="width:700px;height:250px"
    url="/visual/cuarto/models/getData.php"
    toolbar="#toolbar" pagination="true"
    rownumbers="true" fitColumns="true" singleSelect="true">
<thead>
    <tr>
        <th field="est_cedula" width="50">CEDULA</th>
        <th field="est_nombre" width="50">NOMBRE</th>
        <th field="est_apellido" width="50">APELLIDO</th>
        <th field="est_direccion" width="50">DIRECCION</th>
        <th field="est_telefono" width="50">TELEFONO</th>
        <th field="est_genero" width="50">GENERO</th>
    </tr>
</thead>
</table>

<div id="toolbar">
    <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-add" plain="true" onclick="newUser()">Crear</a>
    <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-edit" plain="true" onclick="editUser()">Editar</a>
    <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-remove" plain="true" onclick="destroyUser()">Eliminar</a>
    <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-search" plain="true" onclick="searchStudent()">Buscar Estudiante</a>
    <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-reload" plain="true" onclick="showAllStudents()">Mostrar Todos</a>
    <!-- SECCIÓN DE REPORTES -->
<select id="reportSelector" class="easyui-combobox" style="width:200px;">
    <option value="jasper">📘 Reporte Jasper (Java)</option>
    <option value="php">📄 Reporte PDF (PHP)</option>
</select>

<a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-print" plain="true"
   onclick="generateReport()">Generar Reporte</a>

</div>

<!-- MODAL -->
<div id="dlg" class="easyui-dialog" style="width:400px"
    data-options="closed:true,modal:true,border:'thin',buttons:'#dlg-buttons'">

    <form id="fm" method="post" novalidate style="margin:0;padding:20px 50px">
        <h3>Información del Estudiante</h3>

        <!-- CEDULA -->
        <div style="margin-bottom:10px">
            <input name="est_cedula" id="cedula" class="easyui-textbox"
                required="true" label="CEDULA:" style="width:100%"
                validType="length[10,10]"
                maxlength="10"
                oninput="this.value = this.value.replace(/[^0-9]/g,'')">
        </div>

        <!-- NOMBRE -->
        <div style="margin-bottom:10px">
            <input name="est_nombre" class="easyui-textbox"
                required="true" label="NOMBRE:" style="width:100%">
        </div>

        <!-- APELLIDO -->
        <div style="margin-bottom:10px">
            <input name="est_apellido" class="easyui-textbox"
                required="true" label="APELLIDO:" style="width:100%">
        </div>

        <!-- DIRECCION -->
        <div style="margin-bottom:10px">
            <input name="est_direccion" class="easyui-textbox"
                required="true" label="DIRECCION:" style="width:100%">
        </div>

        <!-- TELEFONO -->
        <div style="margin-bottom:10px">
            <input name="est_telefono" id="telefono" class="easyui-textbox"
                required="true" label="TELEFONO:" style="width:100%"
                validType="length[10,10]"
                maxlength="10"
                oninput="this.value = this.value.replace(/[^0-9]/g,'')">
        </div>

        <!-- GENERO -->
        <div style="margin-bottom:10px">
            <input name="est_genero" class="easyui-textbox"
                required="true" label="GENERO:" style="width:100%">
        </div>
    </form>
</div>

<!-- BOTONES -->
<div id="dlg-buttons">
    <a href="javascript:void(0)" class="easyui-linkbutton c6" iconCls="icon-ok"
       onclick="saveUser()" style="width:90px">Guardar</a>
    <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-cancel"
       onclick="javascript:$('#dlg').dialog('close')" style="width:90px">Cancelar</a>
</div>


<script type="text/javascript">
    var url;

    /** CREAR **/
    function newUser(){
        $('#dlg').dialog('open').dialog('center').dialog('setTitle','Nuevo Estudiante');
        $('#fm').form('clear');

        // cedula editable
        $('#cedula').textbox('readonly', false);

        url = '';
    }

    /** EDITAR **/
    function editUser(){
        var row = $('#dg').datagrid('getSelected');
        if (row){
            $('#dlg').dialog('open').dialog('center').dialog('setTitle','Editar Estudiante');
            $('#fm').form('load',row);

            // deshabilitar visualmente pero enviando el valor
            $('#cedula').textbox('readonly', true);

            url = '/visual/cuarto/models/updateUser.php';
        }
    }

    /** GUARDAR **/
    function saveUser(){
        $('#fm').form('submit',{
            url: url ? url : "/visual/cuarto/models/createUser.php",
            iframe: false,
            onSubmit: function(){
                return $(this).form('validate');
            },
            success: function(result){
                var result = eval('(' + result + ')');
                if (result.errorMsg){
                    $.messager.show({
                        title: 'Error',
                        msg: result.errorMsg
                    });
                } else {
                    $('#dlg').dialog('close');
                    $('#dg').datagrid('reload');
                    url = '';
                }
            }
        });
    }

    /** ELIMINAR **/
    function destroyUser(){
        var row = $('#dg').datagrid('getSelected');
        if (row){
            $.messager.confirm('Confirmación','¿Desea eliminar este estudiante?',function(r){
                if (r){
                    $.get('/visual/cuarto/models/removeUser.php',
                        { est_cedula: row.est_cedula },
                        function(result){
                            if (result.success){
                                $('#dg').datagrid('reload');
                            } else {
                                $.messager.show({
                                    title: 'Error',
                                    msg: result.errorMsg
                                });
                            }
                        },'json'
                    );
                }
            });
        }
    }

    /** BUSCAR **/
    function searchStudent(){
        var ced = prompt('Ingrese la cédula del estudiante:');
        if (ced === null) return;
        ced = ced.trim();

        if (!ced){
            $.messager.alert('Aviso','Debe ingresar una cédula.','info');
            return;
        }

        $.getJSON('/visual/cuarto/models/student.php', { est_cedula: ced }, function(result){
            if (!result){
                $.messager.show({ title: 'Error', msg: 'Respuesta vacía del servidor' });
                return;
            }

            if (result.errorMsg){
                $.messager.show({ title: 'Error', msg: result.errorMsg });
                return;
            }

            var rows = [];

            if (Array.isArray(result)){
                rows = result;
            } 
            else if (result.rows && Array.isArray(result.rows)){
                rows = result.rows;
            } 
            else if (result.est_cedula){
                rows = [result];
            } 
            else if (result.success && result.data){
                rows = Array.isArray(result.data) ? result.data : [result.data];
            }

            if (rows.length === 0){
                $.messager.alert('No encontrado','No se encontró el estudiante con cédula: '+ced,'info');
            } else {
                $('#dg').datagrid('loadData', { total: rows.length, rows: rows });
            }
        }).fail(function(){
            window.alert('No existe un estudiante con esa cédula.');
        });
    }

    /** MOSTRAR TODO **/
    function showAllStudents(){
        $('#dg').datagrid({
            url: '/visual/cuarto/models/getData.php'
        });
    }

    /** REPORTE EN PDF **/
/** GENERAR REPORTE **/
function generateReport(){
    var rep = $('#reportSelector').combobox('getValue');

    if(rep === "jasper"){
        window.open("/visual/cuarto/Jasper/ReporteJasper.php", "_blank");
    }

    if(rep === "php"){
        window.open("/visual/cuarto/models/reporte.php", "_blank");
    }
}


</script>
