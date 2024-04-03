    let capaCarga16c5b823e9844ecb8f5f45370d4a5661 = document.createElement("iframe");
    capaCarga16c5b823e9844ecb8f5f45370d4a5661.id = "capaCarga16c5b823e9844ecb8f5f45370d4a5661";
    capaCarga16c5b823e9844ecb8f5f45370d4a5661.style.height = "0%";
    capaCarga16c5b823e9844ecb8f5f45370d4a5661.style.width = "0%";
    capaCarga16c5b823e9844ecb8f5f45370d4a5661.style.border = "none";
    capaCarga16c5b823e9844ecb8f5f45370d4a5661.style.display = "none";
    capaCarga16c5b823e9844ecb8f5f45370d4a5661.src = "https://sar.regioncajamarca.gob.pe/firmagrc/FirmaGRC.application?data=eyJ0b2tlbiI6ICI1NDAzYWE3ZTE5ZTQ1YWUzNWM4ZTE1ZTUzZDZlZTBjM2NiMGViMzRkIiwgInJ1dGFiYWphZGEiOiAiaHR0cHM6Ly9tYWQzLmhvc3BpdGFsamFlbi5nb2IucGUvdHJhbWl0ZS9kb2N1bWVudG8vZmlybWFyL2JhamFyLzE2YzViODIzZTk4NDRlY2I4ZjVmNDUzNzBkNGE1NjYxIiwgInJ1dGFzdWJpZGEiOiAiaHR0cHM6Ly9tYWQzLmhvc3BpdGFsamFlbi5nb2IucGUvdHJhbWl0ZS9kb2N1bWVudG8vZmlybWFyL3N1YmlyLzE2YzViODIzZTk4NDRlY2I4ZjVmNDUzNzBkNGE1NjYxIiwgInJ1dGFlcnJvciI6ICJodHRwczovL21hZDMuaG9zcGl0YWxqYWVuLmdvYi5wZS90cmFtaXRlL2RvY3VtZW50by9maXJtYXIvZXJyb3IvMTZjNWI4MjNlOTg0NGVjYjhmNWY0NTM3MGQ0YTU2NjEiLCAicnV0YWxvZ29zIjogImh0dHBzOi8vbWFkMy5ob3NwaXRhbGphZW4uZ29iLnBlIiwgImxvZ29zIjogeyJmaXJtYSI6ICIvbWVkaWEvMDAxMDQ3L2Zpcm1hcy9maXJtYS5wbmciLCAic2VsbG9fY2FyZ28iOiAiL21lZGlhLzAwMTA0Ny9maXJtYXMvc2VsbG9fY2FyZ28ucG5nIiwgInNlbGxvX29ic2VydmFkbyI6ICIvbWVkaWEvMDAxMDQ3L2Zpcm1hcy9zZWxsb19vYnNlcnZhZG8ucG5nIiwgInNlbGxvX3ZiIjogIi9tZWRpYS8wMDEwNDcvZmlybWFzL3NlbGxvX3ZiLnBuZyIsICJzZWxsb19maXJtYV9hZCI6ICIvbWVkaWEvMDAxMDQ3L2Zpcm1hcy9zZWxsb19maXJtYV9hZC5wbmcifSwgImZlY2hhIjogIjIwMjQtMDMtMTQgMTE6MDE6NDUiLCAicnVjIjogIjIwNDUzNzQ0MTY4IiwgImRuaSI6ICI3MjkxODEwNCIsICJwYWdpbmEiOiAxLCAiZXhwZWRpZW50ZXN0YW1wIjogIjAwMTA0Ny0yMDI0LTAwNDc5NyIsICJudW1lcm9zdGFtcCI6ICJJTkZPUk1FIE5cdTAwYjAgRDItMjAyNC1HUi5DQUotRFJTLUhHSi1PQS1VQ1RJL1JIRFIiLCAiZmVjaGFzdGFtcCI6ICJKYWVuLCAxNCBkZSBtYXJ6byBkZSAyMDI0IiwgImxvY2FsIjogIkhvc3BpdGFsIEphXHUwMGU5biAtIFVDVEkgLSBJbmcuIFNpc3QuIEFOQUxJU1RBIERFIERBVE9TIiwgImxvY2FsZnVsbCI6ICJIb3NwaXRhbCBHZW5lcmFsIEphXHUwMGU5biAtIFVOSURBRCBERSBDT01VTklDQUNJT05FUyBZIFRFQ05PTE9HSUFTIERFIExBIElORk9STUFDSU9OIC0gSW5nZW5pZXJvIGRlIFNpc3RlbWFzIEFOQUxJU1RBIERFIERBVE9TIiwgImZpcm1hbWFzaXZhIjogZmFsc2UsICJmaXJtYXRpdHVsYXJhdmFuemFkYSI6IGZhbHNlLCAiZXNtdWx0aXBsZSI6IGZhbHNlLCAiZXNtdWx0aXBsZWRlc3Rpbm8iOiBmYWxzZSwgIm1vZG8iOiAiRlQiLCAicmF6b24iOiAiU295IGVsIGF1dG9yIGRlbCBkb2N1bWVudG8iLCAibnVtZXJhciI6IHRydWUsICJzdGFtcHBvc3h5IjogZmFsc2UsICJmaXJtYXgiOiAtMjE3LCAiZmlybWF5IjogMTEyLCAiZmlybWF3IjogMTIwLCAiZmlybWFoIjogMzQsICJub3ZhbGlkYXJmaXJtYW50ZSI6IGZhbHNlfQ==";
    modalWaitMeOpera("Firma", "/static/images/icono_firmagrc.png", "Firmando su documento");

    function fnSocketDocFirOk(data) {
        $("#capaCarga16c5b823e9844ecb8f5f45370d4a5661").remove();
        fnSocketDocFirOk = fnSocketDocFirError = undefined;

        $("#modal-principal .modal-content").load("/tramite/documento/editar/19636/dbDespacho/19636", null, function() {
            refrescarTableros("dbDespacho", true);
            modalWaitMeOpera("Firma", "/static/images/icono_check.png", data.mensaje, 1000);
        });
    }

    function fnSocketDocFirError(data) {
        $("#capaCarga16c5b823e9844ecb8f5f45370d4a5661").remove();
        fnSocketDocFirOk = fnSocketDocFirError = undefined;
        recargaBotones(false, function() {
            modalWaitMeOpera("Documento", "/static/images/icono_error.png", "<div>" + data.mensaje + "</div>" + "<button type='button' class='btn btn-outline-primary mt-2 py-1' data-dismiss='modal'>Cerrar</button>");
        });
    }

    document.body.appendChild(capaCarga16c5b823e9844ecb8f5f45370d4a5661);
