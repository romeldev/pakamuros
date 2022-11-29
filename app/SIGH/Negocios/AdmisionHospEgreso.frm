VERSION 5.00
Object = "{C932BA88-4374-101B-A56C-00AA003668DC}#1.1#0"; "msmask32.ocx"
Object = "{5A9433E9-DD7B-4529-91B6-A5E8CA054615}#2.0#0"; "IGULTR~1.OCX"
Object = "{BDC217C8-ED16-11CD-956C-0000C04E4C0A}#1.1#0"; "tabctl32.ocx"
Begin VB.Form AdmisionHospEgreso 
   BorderStyle     =   3  'Fixed Dialog
   Caption         =   "Egresos"
   ClientHeight    =   11310
   ClientLeft      =   45
   ClientTop       =   330
   ClientWidth     =   12615
   ControlBox      =   0   'False
   Icon            =   "AdmisionHospEgreso.frx":0000
   LinkTopic       =   "Form1"
   MaxButton       =   0   'False
   MinButton       =   0   'False
   ScaleHeight     =   11310
   ScaleWidth      =   12615
   ShowInTaskbar   =   0   'False
   StartUpPosition =   2  'CenterScreen
   Begin VB.Frame Frame4 
      Height          =   915
      Left            =   0
      TabIndex        =   9
      Top             =   10440
      Width           =   12615
      Begin VB.CommandButton bntRevertirAlta 
         Caption         =   "Revertir Alta"
         DisabledPicture =   "AdmisionHospEgreso.frx":0CCA
         DownPicture     =   "AdmisionHospEgreso.frx":1055
         BeginProperty Font 
            Name            =   "Tahoma"
            Size            =   9
            Charset         =   0
            Weight          =   400
            Underline       =   0   'False
            Italic          =   0   'False
            Strikethrough   =   0   'False
         EndProperty
         Height          =   675
         Left            =   3600
         Picture         =   "AdmisionHospEgreso.frx":13E8
         Style           =   1  'Graphical
         TabIndex        =   64
         Top             =   120
         Visible         =   0   'False
         Width           =   1155
      End
      Begin VB.CommandButton btnEpicrisis 
         Caption         =   "Epicrisis"
         BeginProperty Font 
            Name            =   "Tahoma"
            Size            =   9
            Charset         =   0
            Weight          =   400
            Underline       =   0   'False
            Italic          =   0   'False
            Strikethrough   =   0   'False
         EndProperty
         Height          =   735
         Left            =   8640
         Picture         =   "AdmisionHospEgreso.frx":1779
         Style           =   1  'Graphical
         TabIndex        =   63
         Top             =   120
         Visible         =   0   'False
         Width           =   1680
      End
      Begin VB.CommandButton btnPapeleta 
         Caption         =   "   Papeleta de Alta"
         BeginProperty Font 
            Name            =   "Tahoma"
            Size            =   9
            Charset         =   0
            Weight          =   400
            Underline       =   0   'False
            Italic          =   0   'False
            Strikethrough   =   0   'False
         EndProperty
         Height          =   735
         Left            =   120
         Picture         =   "AdmisionHospEgreso.frx":1C52
         Style           =   1  'Graphical
         TabIndex        =   60
         Top             =   120
         Visible         =   0   'False
         Width           =   1245
      End
      Begin VB.TextBox txtcuenta 
         Height          =   375
         Left            =   2040
         TabIndex        =   55
         Text            =   "txtcuenta"
         Top             =   360
         Visible         =   0   'False
         Width           =   1335
      End
      Begin VB.CommandButton btnImprimeFichaSIS 
         Caption         =   "Imp.FUA"
         BeginProperty Font 
            Name            =   "Tahoma"
            Size            =   9
            Charset         =   0
            Weight          =   400
            Underline       =   0   'False
            Italic          =   0   'False
            Strikethrough   =   0   'False
         EndProperty
         Height          =   735
         Left            =   10680
         Picture         =   "AdmisionHospEgreso.frx":212B
         Style           =   1  'Graphical
         TabIndex        =   10
         Top             =   120
         Visible         =   0   'False
         Width           =   1245
      End
      Begin VB.CommandButton btnCancelar 
         Caption         =   "Cancelar"
         DisabledPicture =   "AdmisionHospEgreso.frx":2604
         DownPicture     =   "AdmisionHospEgreso.frx":2AC8
         BeginProperty Font 
            Name            =   "Tahoma"
            Size            =   9
            Charset         =   0
            Weight          =   400
            Underline       =   0   'False
            Italic          =   0   'False
            Strikethrough   =   0   'False
         EndProperty
         Height          =   675
         Left            =   6000
         Picture         =   "AdmisionHospEgreso.frx":2FB4
         Style           =   1  'Graphical
         TabIndex        =   8
         Top             =   120
         Width           =   1185
      End
      Begin VB.CommandButton btnAceptar 
         Caption         =   "Aceptar (F2)"
         DisabledPicture =   "AdmisionHospEgreso.frx":34A0
         DownPicture     =   "AdmisionHospEgreso.frx":3900
         BeginProperty Font 
            Name            =   "Tahoma"
            Size            =   9
            Charset         =   0
            Weight          =   400
            Underline       =   0   'False
            Italic          =   0   'False
            Strikethrough   =   0   'False
         EndProperty
         Height          =   675
         Left            =   4800
         Picture         =   "AdmisionHospEgreso.frx":3D75
         Style           =   1  'Graphical
         TabIndex        =   7
         Top             =   120
         Width           =   1185
      End
   End
   Begin TabDlg.SSTab TabEgresos 
      Height          =   10515
      Left            =   0
      TabIndex        =   11
      Top             =   0
      Width           =   12645
      _ExtentX        =   22304
      _ExtentY        =   18547
      _Version        =   393216
      Tabs            =   4
      TabsPerRow      =   4
      TabHeight       =   520
      ForeColor       =   13653559
      BeginProperty Font {0BE35203-8F91-11CE-9DE3-00AA004BB851} 
         Name            =   "Tahoma"
         Size            =   9
         Charset         =   0
         Weight          =   400
         Underline       =   0   'False
         Italic          =   0   'False
         Strikethrough   =   0   'False
      EndProperty
      TabCaption(0)   =   "3.1 Egreso"
      TabPicture(0)   =   "AdmisionHospEgreso.frx":41EA
      Tab(0).ControlEnabled=   -1  'True
      Tab(0).Control(0)=   "UcEpisodioClinico1"
      Tab(0).Control(0).Enabled=   0   'False
      Tab(0).Control(1)=   "ucDiagnosticosEgreso"
      Tab(0).Control(1).Enabled=   0   'False
      Tab(0).Control(2)=   "Frame1"
      Tab(0).Control(2).Enabled=   0   'False
      Tab(0).Control(3)=   "fraDatosReferenciaDestino"
      Tab(0).Control(3).Enabled=   0   'False
      Tab(0).ControlCount=   4
      TabCaption(1)   =   "3.2 Complicaciones"
      TabPicture(1)   =   "AdmisionHospEgreso.frx":4206
      Tab(1).ControlEnabled=   0   'False
      Tab(1).Control(0)=   "ucDiagnosticoComplicaciones"
      Tab(1).ControlCount=   1
      TabCaption(2)   =   "3.3 Nacimientos"
      TabPicture(2)   =   "AdmisionHospEgreso.frx":4222
      Tab(2).ControlEnabled=   0   'False
      Tab(2).Control(0)=   "ucDiagnosticoNacimiento"
      Tab(2).Control(1)=   "ucNacimientoDetalle1"
      Tab(2).Control(2)=   "btnMedicoRespNacimiento"
      Tab(2).Control(2).Enabled=   0   'False
      Tab(2).Control(3)=   "Frame5"
      Tab(2).ControlCount=   4
      TabCaption(3)   =   "3.4 Mortalidad"
      TabPicture(3)   =   "AdmisionHospEgreso.frx":423E
      Tab(3).ControlEnabled=   0   'False
      Tab(3).Control(0)=   "ucDiagnosticosMortalidad"
      Tab(3).Control(1)=   "Frame3"
      Tab(3).Control(2)=   "Frame2"
      Tab(3).ControlCount=   3
      Begin VB.Frame Frame2 
         Caption         =   " Diagn�sticos de mortalidad     (F1=Todos Dx)"
         BeginProperty Font 
            Name            =   "Tahoma"
            Size            =   9
            Charset         =   0
            Weight          =   700
            Underline       =   0   'False
            Italic          =   0   'False
            Strikethrough   =   0   'False
         EndProperty
         Height          =   4065
         Left            =   -74760
         TabIndex        =   65
         Top             =   1680
         Width           =   11625
         Begin VB.TextBox txtcombito 
            Height          =   320
            Left            =   9120
            TabIndex        =   74
            Top             =   300
            Visible         =   0   'False
            Width           =   1095
         End
         Begin VB.ComboBox cmbIdTipoDiagnostico 
            Height          =   315
            Left            =   1680
            Style           =   2  'Dropdown List
            TabIndex        =   73
            Top             =   680
            Width           =   2325
         End
         Begin VB.TextBox txtIdDiagnostico 
            Height          =   320
            Left            =   7800
            TabIndex        =   72
            Top             =   300
            Visible         =   0   'False
            Width           =   495
         End
         Begin VB.TextBox txtDiagnosticos 
            Height          =   320
            Left            =   1680
            TabIndex        =   71
            Top             =   300
            Width           =   5535
         End
         Begin VB.CommandButton btnBuscarDiagnosticos 
            Caption         =   "..."
            Height          =   320
            Left            =   7320
            TabIndex        =   70
            Top             =   300
            Width           =   375
         End
         Begin VB.CommandButton btnAgregarDiagnosticos 
            DisabledPicture =   "AdmisionHospEgreso.frx":425A
            DownPicture     =   "AdmisionHospEgreso.frx":4643
            Height          =   315
            Left            =   4080
            Picture         =   "AdmisionHospEgreso.frx":4A4F
            Style           =   1  'Graphical
            TabIndex        =   69
            Top             =   680
            Width           =   375
         End
         Begin VB.CommandButton btnQuitarDiagnosticos 
            DisabledPicture =   "AdmisionHospEgreso.frx":4E36
            DownPicture     =   "AdmisionHospEgreso.frx":51C1
            Height          =   315
            Left            =   4560
            Picture         =   "AdmisionHospEgreso.frx":5554
            Style           =   1  'Graphical
            TabIndex        =   68
            Top             =   680
            Width           =   375
         End
         Begin VB.TextBox txtIdSexo 
            Height          =   320
            Left            =   8400
            TabIndex        =   67
            Text            =   "txtIdSexo"
            Top             =   300
            Visible         =   0   'False
            Width           =   615
         End
         Begin VB.TextBox txtInter 
            Height          =   320
            Left            =   10320
            TabIndex        =   66
            Top             =   300
            Visible         =   0   'False
            Width           =   495
         End
         Begin UltraGrid.SSUltraGrid grdDiagnosticosMortalidad 
            Height          =   2775
            Left            =   120
            TabIndex        =   75
            Top             =   1080
            Width           =   11055
            _ExtentX        =   19500
            _ExtentY        =   4895
            _Version        =   131072
            GridFlags       =   17040384
            LayoutFlags     =   67108864
            Caption         =   "Diagn�sticos"
         End
         Begin VB.Label lblDiagnostico 
            Caption         =   "Tipo diagn�stico:"
            BeginProperty Font 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Height          =   285
            Left            =   240
            TabIndex        =   77
            Top             =   680
            Width           =   1470
         End
         Begin VB.Label Label20 
            Caption         =   "Diagn�sticos:"
            BeginProperty Font 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Height          =   255
            Left            =   240
            TabIndex        =   76
            Top             =   300
            Width           =   1095
         End
      End
      Begin VB.Frame fraDatosReferenciaDestino 
         Caption         =   "Referencia Destino"
         BeginProperty Font 
            Name            =   "Tahoma"
            Size            =   9
            Charset         =   0
            Weight          =   700
            Underline       =   0   'False
            Italic          =   0   'False
            Strikethrough   =   0   'False
         EndProperty
         Height          =   1305
         Left            =   120
         TabIndex        =   35
         Top             =   5640
         Width           =   5625
         Begin VB.TextBox txtIdEstablecimientoDestino 
            Height          =   315
            Left            =   1590
            TabIndex        =   40
            Top             =   600
            Width           =   975
         End
         Begin VB.TextBox lblNombreDestinoReferencia 
            Height          =   315
            Left            =   3000
            TabIndex        =   39
            TabStop         =   0   'False
            Top             =   600
            Width           =   2535
         End
         Begin VB.ComboBox cmbIdTipoReferenciaDestino 
            Height          =   315
            Left            =   1590
            TabIndex        =   38
            Top             =   240
            Width           =   3975
         End
         Begin VB.CommandButton btnBuscarEstablecimientoDestino 
            Caption         =   "..."
            Height          =   315
            Left            =   2610
            TabIndex        =   37
            TabStop         =   0   'False
            Top             =   600
            Width           =   315
         End
         Begin VB.TextBox txtReferenciaD 
            Height          =   315
            Left            =   1590
            TabIndex        =   36
            Top             =   930
            Width           =   975
         End
         Begin VB.Label lblIdEstablecimientoDestino 
            BackStyle       =   0  'Transparent
            Caption         =   "Establec.Referen"
            BeginProperty Font 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Height          =   300
            Left            =   120
            TabIndex        =   43
            Top             =   630
            Width           =   1410
         End
         Begin VB.Label lblIdTipoReferenciaDestino 
            BackStyle       =   0  'Transparent
            Caption         =   "Tipo referencia"
            BeginProperty Font 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Height          =   315
            Left            =   90
            TabIndex        =   42
            Top             =   240
            Width           =   1365
         End
         Begin VB.Label Label8 
            BackStyle       =   0  'Transparent
            Caption         =   "N� Referencia"
            BeginProperty Font 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Height          =   285
            Left            =   150
            TabIndex        =   41
            Top             =   990
            Width           =   1365
         End
      End
      Begin VB.Frame Frame1 
         Caption         =   "Egreso"
         BeginProperty Font 
            Name            =   "Tahoma"
            Size            =   9
            Charset         =   0
            Weight          =   700
            Underline       =   0   'False
            Italic          =   0   'False
            Strikethrough   =   0   'False
         EndProperty
         Height          =   5085
         Left            =   120
         TabIndex        =   19
         Top             =   480
         Width           =   12345
         Begin VB.TextBox txtNroActaDef 
            BeginProperty Font 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Height          =   330
            Left            =   10320
            TabIndex        =   79
            TabStop         =   0   'False
            Top             =   550
            Visible         =   0   'False
            Width           =   1650
         End
         Begin VB.TextBox txtEnfermedadActual 
            BeginProperty Font 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Height          =   1095
            Left            =   1620
            MultiLine       =   -1  'True
            ScrollBars      =   2  'Vertical
            TabIndex        =   62
            Top             =   3960
            Width           =   10335
         End
         Begin VB.TextBox txtratamiento 
            BeginProperty Font 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            ForeColor       =   &H00000000&
            Height          =   1185
            Left            =   1620
            MultiLine       =   -1  'True
            ScrollBars      =   2  'Vertical
            TabIndex        =   57
            Top             =   2760
            Width           =   10365
         End
         Begin VB.TextBox txtpronostico 
            BackColor       =   &H80000014&
            BeginProperty Font 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            ForeColor       =   &H00000000&
            Height          =   1065
            Left            =   1620
            MultiLine       =   -1  'True
            ScrollBars      =   2  'Vertical
            TabIndex        =   56
            Top             =   1680
            Width           =   10365
         End
         Begin VB.CommandButton btnBuscarMedicosEgreso 
            Caption         =   "..."
            Height          =   345
            Left            =   4290
            TabIndex        =   51
            Top             =   1290
            Visible         =   0   'False
            Width           =   345
         End
         Begin VB.TextBox txtNroCamaEgreso 
            BeginProperty Font 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Height          =   315
            Left            =   7290
            TabIndex        =   24
            Top             =   570
            Width           =   885
         End
         Begin VB.TextBox txtIdServicioEgreso 
            BeginProperty Font 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Height          =   315
            Left            =   1620
            TabIndex        =   23
            TabStop         =   0   'False
            Top             =   600
            Width           =   915
         End
         Begin VB.TextBox txtIdMedicoEgreso 
            BeginProperty Font 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Height          =   315
            Left            =   4650
            TabIndex        =   22
            Top             =   1290
            Width           =   885
         End
         Begin VB.TextBox lblNombreServicioEgreso 
            BeginProperty Font 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Height          =   315
            Left            =   2580
            TabIndex        =   21
            TabStop         =   0   'False
            Top             =   600
            Width           =   2970
         End
         Begin VB.ComboBox cmbIdDestinoAtencion 
            BeginProperty Font 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Height          =   330
            ItemData        =   "AdmisionHospEgreso.frx":58E5
            Left            =   1620
            List            =   "AdmisionHospEgreso.frx":58E7
            TabIndex        =   0
            Top             =   210
            Width           =   3960
         End
         Begin VB.ComboBox cmbCondicionAlta 
            BeginProperty Font 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Height          =   330
            Left            =   7290
            TabIndex        =   5
            Top             =   930
            Width           =   4710
         End
         Begin VB.ComboBox cmbTipoAlta 
            BeginProperty Font 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Height          =   330
            Left            =   7290
            TabIndex        =   4
            Top             =   210
            Width           =   4725
         End
         Begin VB.CommandButton cmdBuscaCamaEgreso 
            Caption         =   "..."
            Height          =   315
            Left            =   8250
            TabIndex        =   20
            TabStop         =   0   'False
            Top             =   570
            Width           =   315
         End
         Begin VB.TextBox lblNombreMedicoEgreso 
            BeginProperty Font 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Height          =   315
            Left            =   1620
            TabIndex        =   3
            TabStop         =   0   'False
            Top             =   1290
            Width           =   2655
         End
         Begin MSMask.MaskEdBox txtHoraEgreso 
            Height          =   315
            Left            =   3045
            TabIndex        =   2
            Top             =   930
            Width           =   735
            _ExtentX        =   1296
            _ExtentY        =   556
            _Version        =   393216
            MaxLength       =   5
            BeginProperty Font {0BE35203-8F91-11CE-9DE3-00AA004BB851} 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Mask            =   "##:##"
            PromptChar      =   "_"
         End
         Begin MSMask.MaskEdBox txtFechaEgreso 
            Height          =   315
            Left            =   1620
            TabIndex        =   1
            Top             =   930
            Width           =   1335
            _ExtentX        =   2355
            _ExtentY        =   556
            _Version        =   393216
            MaxLength       =   10
            BeginProperty Font {0BE35203-8F91-11CE-9DE3-00AA004BB851} 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Mask            =   "##/##/####"
            PromptChar      =   "_"
         End
         Begin MSMask.MaskEdBox txtHoraEgresoAdm 
            Height          =   315
            Left            =   8715
            TabIndex        =   25
            Top             =   1260
            Width           =   735
            _ExtentX        =   1296
            _ExtentY        =   556
            _Version        =   393216
            MaxLength       =   5
            BeginProperty Font {0BE35203-8F91-11CE-9DE3-00AA004BB851} 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Mask            =   "##:##"
            PromptChar      =   "_"
         End
         Begin MSMask.MaskEdBox txtFechaEgresoAdm 
            Height          =   315
            Left            =   7290
            TabIndex        =   26
            Top             =   1260
            Width           =   1335
            _ExtentX        =   2355
            _ExtentY        =   556
            _Version        =   393216
            MaxLength       =   10
            BeginProperty Font {0BE35203-8F91-11CE-9DE3-00AA004BB851} 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Mask            =   "##/##/####"
            PromptChar      =   "_"
         End
         Begin VB.Label lblNroActaDef 
            AutoSize        =   -1  'True
            Caption         =   "Nro. Acta Defunci�n"
            BeginProperty Font 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Height          =   210
            Left            =   8640
            TabIndex        =   78
            Top             =   600
            Visible         =   0   'False
            Width           =   1665
         End
         Begin VB.Label lblEnfermerdadActual 
            Caption         =   "Resumen Enfermedad Actual"
            BeginProperty Font 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Height          =   735
            Left            =   120
            TabIndex        =   61
            Top             =   3960
            Width           =   1455
         End
         Begin VB.Label lblRecomendacion 
            Caption         =   "Recomendaciones y Tratamiento:"
            BeginProperty Font 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Height          =   555
            Left            =   120
            TabIndex        =   59
            Top             =   2880
            Width           =   1455
         End
         Begin VB.Label lbPronostico 
            Caption         =   "Pron�stico y Evoluci�n"
            BeginProperty Font 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Height          =   555
            Left            =   120
            TabIndex        =   58
            Top             =   1680
            Width           =   1335
         End
         Begin VB.Label lblIdAtencion 
            Alignment       =   1  'Right Justify
            Caption         =   "..."
            BeginProperty Font 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            ForeColor       =   &H000000FF&
            Height          =   285
            Left            =   10620
            TabIndex        =   52
            Top             =   1320
            Visible         =   0   'False
            Width           =   735
         End
         Begin VB.Label lblNroCamaEgreso 
            AutoSize        =   -1  'True
            Caption         =   "Cama egreso"
            BeginProperty Font 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Height          =   210
            Left            =   5820
            TabIndex        =   34
            Top             =   630
            Width           =   1050
         End
         Begin VB.Label Label49 
            Caption         =   "Servicio egreso"
            BeginProperty Font 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Height          =   315
            Left            =   120
            TabIndex        =   33
            Top             =   600
            Width           =   1395
         End
         Begin VB.Label Label48 
            AutoSize        =   -1  'True
            Caption         =   "Tipo alta"
            BeginProperty Font 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Height          =   210
            Left            =   5820
            TabIndex        =   32
            Top             =   240
            Width           =   705
         End
         Begin VB.Label Label46 
            AutoSize        =   -1  'True
            Caption         =   "Condici�n alta"
            BeginProperty Font 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Height          =   210
            Left            =   5820
            TabIndex        =   31
            Top             =   990
            Width           =   1125
         End
         Begin VB.Label lblFechaEgresoAdm 
            AutoSize        =   -1  'True
            Caption         =   "Fecha alta adm."
            BeginProperty Font 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Height          =   210
            Left            =   5820
            TabIndex        =   30
            Top             =   1350
            Width           =   1290
         End
         Begin VB.Label lblFechaAlta 
            Caption         =   "Fecha alta"
            BeginProperty Font 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Height          =   315
            Left            =   120
            TabIndex        =   29
            Top             =   960
            Width           =   1230
         End
         Begin VB.Label Label29 
            Caption         =   "Destino"
            BeginProperty Font 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Height          =   315
            Left            =   120
            TabIndex        =   28
            Top             =   240
            Width           =   1155
         End
         Begin VB.Label Label43 
            Caption         =   "M�dico egreso"
            BeginProperty Font 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Height          =   315
            Left            =   120
            TabIndex        =   27
            Top             =   1320
            Width           =   1335
         End
      End
      Begin VB.Frame Frame5 
         Height          =   615
         Left            =   -74880
         TabIndex        =   15
         Top             =   480
         Width           =   11475
         Begin VB.TextBox lblNombreMedicoNacimiento 
            Height          =   315
            Left            =   3585
            TabIndex        =   17
            TabStop         =   0   'False
            Top             =   195
            Width           =   7755
         End
         Begin VB.TextBox txtIdMedicoNacimiento 
            Height          =   315
            Left            =   2220
            MaxLength       =   10
            TabIndex        =   16
            Top             =   195
            Width           =   945
         End
         Begin VB.Label Label3 
            AutoSize        =   -1  'True
            BackColor       =   &H00FFFFFF&
            BackStyle       =   0  'Transparent
            Caption         =   "Medico responsable"
            BeginProperty Font 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Height          =   210
            Left            =   150
            TabIndex        =   18
            Top             =   240
            Width           =   1590
         End
      End
      Begin VB.CommandButton btnMedicoRespNacimiento 
         Caption         =   "..."
         Height          =   315
         Left            =   -71640
         TabIndex        =   14
         TabStop         =   0   'False
         Top             =   660
         Width           =   315
      End
      Begin VB.Frame Frame3 
         Height          =   705
         Left            =   -74850
         TabIndex        =   12
         Top             =   510
         Width           =   2985
         Begin VB.CheckBox chkSeRealizoNecropsia 
            Caption         =   "Se realiz� necropsia?:"
            BeginProperty Font 
               Name            =   "Tahoma"
               Size            =   9
               Charset         =   0
               Weight          =   400
               Underline       =   0   'False
               Italic          =   0   'False
               Strikethrough   =   0   'False
            EndProperty
            Height          =   225
            Left            =   450
            TabIndex        =   13
            Top             =   300
            Width           =   2445
         End
      End
      Begin UltraGrid.SSUltraGrid SSUltraGrid2 
         Height          =   4155
         Left            =   -74760
         TabIndex        =   44
         Top             =   510
         Width           =   11265
         _ExtentX        =   19870
         _ExtentY        =   7329
         _Version        =   131072
         GridFlags       =   17040384
         LayoutFlags     =   67108864
         Caption         =   "Lista de procedimientos"
      End
      Begin UltraGrid.SSUltraGrid SSUltraGrid1 
         Height          =   4155
         Left            =   -74790
         TabIndex        =   45
         Top             =   510
         Width           =   11295
         _ExtentX        =   19923
         _ExtentY        =   7329
         _Version        =   131072
         GridFlags       =   17040384
         LayoutFlags     =   67108864
         Caption         =   "Lista de examenes"
      End
      Begin SISGalenPlus.ucNacimientoDetalle ucNacimientoDetalle1 
         Height          =   3075
         Left            =   -74880
         TabIndex        =   46
         Top             =   1140
         Width           =   11505
         _extentx        =   20294
         _extenty        =   5424
      End
      Begin SISGalenPlus.ucDiagnosticoDetalle ucDiagnosticoNacimiento 
         Height          =   2325
         Left            =   -74910
         TabIndex        =   47
         Top             =   4260
         Width           =   11505
         _extentx        =   20294
         _extenty        =   3731
      End
      Begin SISGalenPlus.ucDiagnosticoDetalle ucDiagnosticoComplicaciones 
         Height          =   4035
         Left            =   -74850
         TabIndex        =   48
         Top             =   480
         Width           =   11415
         _extentx        =   20135
         _extenty        =   7117
      End
      Begin SISGalenPlus.ucDiagnosticoDetalle ucDiagnosticosEgreso 
         Height          =   3615
         Left            =   120
         TabIndex        =   6
         Top             =   6840
         Width           =   12315
         _extentx        =   21722
         _extenty        =   6376
      End
      Begin SISGalenPlus.ucDiagnosticoDetalle ucDiagnosticosMortalidad 
         Height          =   2925
         Left            =   -74760
         TabIndex        =   49
         Top             =   6840
         Visible         =   0   'False
         Width           =   11475
         _extentx        =   20241
         _extenty        =   5159
      End
      Begin SISGalenPlus.UcEpisodioClinico UcEpisodioClinico1 
         Height          =   1335
         Left            =   5790
         TabIndex        =   50
         Top             =   5640
         Width           =   6675
         _extentx        =   11774
         _extenty        =   2355
      End
   End
   Begin SISGalenPlus.ucTransferenciasDetalle ucTransferenciasDetalle1 
      Height          =   2610
      Left            =   0
      TabIndex        =   53
      Top             =   0
      Width           =   10005
      _extentx        =   17648
      _extenty        =   4604
   End
   Begin SISGalenPlus.ucDiagnosticoDetalle ucDiagnosticosIngreso 
      Height          =   2385
      Left            =   0
      TabIndex        =   54
      Top             =   2640
      Visible         =   0   'False
      Width           =   11505
      _extentx        =   20294
      _extenty        =   4207
   End
End
Attribute VB_Name = "AdmisionHospEgreso"
Attribute VB_GlobalNameSpace = False
Attribute VB_Creatable = False
Attribute VB_PredeclaredId = True
Attribute VB_Exposed = False
'------------------------------------------------------------------------------------
'        Organizaci�n: Usaid - Politicas en Salud
'        Aplicativo: SisGalenPlus v.3
'        Programa: Mantenimiento de la Alta Hospitalaria o Emergencia
'        Programado por: Barrantes D
'        Fecha: Enero 2009
'
'------------------------------------------------------------------------------------
Option Explicit

Dim mo_Teclado As New sighEntidades.Teclado
Dim mo_Formulario As New sighEntidades.Formulario
Dim ms_MensajeError As String
Dim mi_Opcion As sghOpciones
Dim ml_IdUsuario As Long
Dim mb_ExistenDatos As Boolean
Dim ml_TipoServicio As sghTipoServicio
Dim mo_Apariencia As New sighEntidades.GridInfragistic
Dim ml_EstadoCuenta As Long
'
Dim mo_ReglasSISgalenhos As New SIGHSis.ReglasSISgalenhos
Dim mo_ReglasFarmacia As New SIGHNegocios.ReglasFarmacia
Dim mo_AdminAdmision As New SIGHNegocios.ReglasAdmision
Dim mo_AdminServiciosComunes As New SIGHNegocios.ReglasComunes
Dim mo_AdminServiciosGeograficos As New SIGHNegocios.ReglasServGeograf
Dim mo_AdminArchivoClinico As New SIGHNegocios.ReglasArchivoClinico
Dim mo_AdminFacturacion As New ReglasFacturacion
Dim mo_AdminSErviciosHosp As New SIGHNegocios.ReglasSErviciosHosp
Dim mo_AdminProgramacion As New SIGHNegocios.ReglasDeProgMedica
Dim ms_ReglasSeguridad As New SIGHNegocios.ReglasDeSeguridad
Dim mo_AdminReportes As New SIGHNegocios.ReglasReportes
Dim mo_AdminHoteleria As New SIGHNegocios.ReglasHoteleria
Dim mo_Reniec As New ReniecGalenhos
Dim mo_ReglasDeProgMedica As New SIGHNegocios.ReglasDeProgMedica
 
'
Dim mo_cmbIdEspecialidadMedico As New sighEntidades.ListaDespleglable
Dim mo_cmbIdServicio As New sighEntidades.ListaDespleglable
Dim mo_cmbIdDestinoAtencion As New sighEntidades.ListaDespleglable
Dim mo_cmbIdTipoReferenciaDestino As New sighEntidades.ListaDespleglable
Dim mo_cmbCondicionAlta As New sighEntidades.ListaDespleglable
Dim mo_cmbTipoAlta As New sighEntidades.ListaDespleglable
'
Dim mo_DoUbicacionPaciente As New doPaciente
Dim mo_AtencionesEmergencia As New DOAtencionEmergencia
Dim mo_AtencionPadre As New DOAtencion
Dim mo_DoAtencionDatosAdicionales As New DoAtencionDatosAdicionales
Dim ldFechaEgresoMedicoAnterior As Date   'cuando se "modifique", generar "consumo por dias estancia"
Dim mo_lnIdTablaLISTBARITEMS As Long, mo_lcNombrePc As String

'------------------------------------------------------------------------------------
'                               VARIABLES CUENTAS DE ATENCION
'------------------------------------------------------------------------------------
Dim mo_CuentasAtencion As New DOCuentaAtencion
Dim ml_idCuentaAtencion As Long
Dim oDatosAltaMedica As New ReglasAdmision
Dim mo_reglasComunes As New ReglasComunes


'------------------------------------------------------------------------------------
'                               VARIABLE PARA LA ATENCION
'------------------------------------------------------------------------------------
Dim mo_Atenciones As New DOAtencion
Dim ml_IdAtencion As Long
Dim ml_IdAtencionEmergencia As Long
Dim oRsEstancia As New Recordset
Dim mrs_OcupacionCamas As New ADODB.Recordset
Dim mo_OcupacionCamas As New Collection
Dim mrs_Interconsulta As New ADODB.Recordset
Dim ml_TipoAccionAdmision As sghTipoAccionEmergenciaYHospitalizacion
Dim ml_IdAtencionPadre As Long

'------------------------------------------------------------------------------------
'                               VARIABLE PARA LA ATENCION HOSPITALIZACION
'------------------------------------------------------------------------------------
Dim ml_IdAtencionHosp As Long
Dim mo_Diagnosticos As New Collection
Dim mo_Procedimientos As New Collection
Dim mo_Examenes As New Collection
Dim mo_Nacimientos As New Collection
Dim mo_NroServiciosQuePasoElPaciente As Long
Dim lcUltimoCodigoDeServicioTransferido As String
Dim rsTopico As New Recordset


'------------------------------------------------------------------------------------
'                               VARIABLE PARA LA FILIACION
'------------------------------------------------------------------------------------
Dim ml_IdPaciente As Long
Dim mo_Pacientes  As New doPaciente
Dim ms_Autogenerado As String
Dim ml_TipoGeneracionHistoria As sghTipoNumeracionDeNroHistoria
Dim mo_Historia As New DOHistoriaClinica

'------------------------------------------------------------------------------------
'                               VARIABLE PARA LA CITA
'------------------------------------------------------------------------------------
Dim ml_IdMedico As Long
Dim ms_NombreMedico  As String
Dim mo_Especialidad As New DOEspecialidades
Dim mo_Paciente As New doPaciente
Dim ml_IdPrestamo As Long
Dim ml_IdEspecialidad As Long

'------------------------------------------------------------------------------------
'                               PACIENTE NUEVO
'------------------------------------------------------------------------------------
Dim oRsFormaPago As New ADODB.Recordset
Dim oRsFuentesFinanciamiento As New ADODB.Recordset

Dim lcApP As String
Dim lcApM As String
Dim lcPnom As String
Dim lcSnombreReniec As String, ldFnacimientoReniec As Date, lnIdSexoReniec As Long
Dim lcDireccionReniec As String, mb_UsoWebReniec As Boolean
Dim lnIdDistritoSIS As Long, lnIdSexoSIS As Long, ldFechaNacimientoSIS As Date, lcSnombreSIS As String
Dim lnIdPlanSIS As Long, lcDniSIS As String, lnAfiliacionSIS1 As String, lnAfiliacionSIS2 As String
Dim lnAfiliacionSIS3 As String, lnAfiliacionSIS4 As Long, lcSIScodigo As String
Dim lcCodigoEstablecimientoAdscripcionSIS As String, lbEncontroAfiliadoEnWebSIS As Boolean
Dim lcBuscaParametro As New SIGHDatos.Parametros
Dim ml_IdServicioConCamaDisponible As Long
Dim lbPacienteNN As Boolean
Dim lnSecuenciaTransferencia As Long
Dim lnFocusCuandoCargeFrm As Long
Dim lbUsuarioConfirmaTransferencia As Boolean
Dim lbUsuarioConfirmaLlegada As Boolean
Dim lcCaptionTab2 As String
Dim lbUltimaTeclaPulsoENTER As Boolean
Dim lnIdPlanAnterior As Long
Dim lnIdTipoFinanciamientoAnterior As Long
Dim mo_lbCargaTablasUnaVez As Boolean
Dim mo_lbNuevoMovimiento As Boolean
Dim lnIdNacimientoSeleccionado As Long
Dim oDoSunasaPacientesHistoricos As New DoSunasaPacientesHistoricos
Dim mo_DOAtencionesCE As New DOAtencionesCE
Dim mb_EsObservacionEmergencia As Boolean
Dim lbBuscaDNIenReniec As Boolean
Dim lcElServicioUsaGalenHos As String
Dim ldFechaActualServidor As Date
Const lbCargaAlaVezCitaPacienteAtencionDA As Boolean = True
Dim ml_ldFechaIngreso As Date, ml_lcHoraIngreso As String
Dim ml_IdFuenteFinanciamiento As Long, ml_IdViasAdmision As Long
Dim mc_FuaVersionFormato As String
Dim rsValidarFechaAlta As New Recordset
Dim mrs_Diagnosticos As New ADODB.Recordset
Dim mo_cmbIdTipoDiagnostico As New sighEntidades.ListaDespleglable
Dim ml_IdListBarItem As Long
Dim ml_EdadPaciente As Long
Dim oRsConcurrencia As ADODB.Recordset
Dim band As Boolean
Dim validarAlta As Boolean


Property Let lbNuevoMovimiento(lValue As Boolean)
   mo_lbNuevoMovimiento = lValue
End Property
Property Let lbCargaTablasUnaVez(lValue As Boolean)
   mo_lbCargaTablasUnaVez = lValue
End Property
Property Let lcNombrePc(lValue As String)
   mo_lcNombrePc = lValue
End Property
Property Let lnIdTablaLISTBARITEMS(lValue As Long)
   mo_lnIdTablaLISTBARITEMS = lValue
   'mgaray09
   setListItemAControlDiagnosticos mo_lnIdTablaLISTBARITEMS
End Property
Property Let IdServicioConCamaDisponible(lValue As Long)
    ml_IdServicioConCamaDisponible = lValue
End Property
Property Get IdServicioConCamaDisponible() As Long
    IdServicioConCamaDisponible = ml_IdServicioConCamaDisponible
End Property

Property Let idMedico(lValue As Long)
   ml_IdMedico = lValue
End Property
Property Get idMedico() As Long
   idMedico = ml_IdMedico
End Property
Property Let IdPrestamo(lValue As Long)
   ml_IdPrestamo = lValue
End Property
Property Get IdPrestamo() As Long
   IdPrestamo = ml_IdPrestamo
End Property
Property Let ExistenDatos(bValue As Boolean)
   mb_ExistenDatos = bValue
End Property
Property Get ExistenDatos() As Boolean
   ExistenDatos = mb_ExistenDatos
End Property
Property Let Opcion(iValue As sghOpciones)
   mi_Opcion = iValue
End Property
Property Get Opcion() As sghOpciones
   Opcion = mi_Opcion
End Property
Property Let MensajeError(sValue As String)
   ms_MensajeError = sValue
End Property
Property Get MensajeError() As String
   MensajeError = ms_MensajeError
End Property
Property Let IdUsuario(lValue As Long)
   ml_IdUsuario = lValue
End Property
Property Get IdUsuario() As Long
   IdUsuario = ml_IdUsuario
End Property
Property Let idCuentaAtencion(lValue As Long)
   ml_idCuentaAtencion = lValue
End Property
Property Get idCuentaAtencion() As Long
   idCuentaAtencion = ml_idCuentaAtencion
End Property
Property Let IdAtencion(lValue As Long)
   ml_IdAtencion = lValue
End Property
Property Get IdAtencion() As Long
   IdAtencion = ml_IdAtencion
End Property
Property Let IdAtencionHosp(lValue As Long)
   ml_IdAtencionHosp = lValue
End Property
Property Get IdAtencionHosp() As Long
   IdAtencionHosp = ml_IdAtencionHosp
End Property
Property Let IdAtencionEmergencia(lValue As Long)
   ml_IdAtencionEmergencia = lValue
End Property
Property Get IdAtencionEmergencia() As Long
   IdAtencionEmergencia = ml_IdAtencionEmergencia
End Property
Property Let IdPaciente(lValue As Long)
   ml_IdPaciente = lValue
End Property
Property Get IdPaciente() As Long
   IdPaciente = ml_IdPaciente
End Property
Property Let TipoServicio(sValue As sghTipoServicio)
   ml_TipoServicio = sValue
End Property
Property Get TipoServicio() As sghTipoServicio
   TipoServicio = ml_TipoServicio
End Property
Property Let TipoGeneracionHistoria(lValue As Long)
   ml_TipoGeneracionHistoria = lValue
End Property
Property Get TipoGeneracionHistoria() As Long
   TipoGeneracionHistoria = ml_TipoGeneracionHistoria
End Property
Property Let IdEspecialidad(lValue As Long)
   ml_IdEspecialidad = lValue
End Property
Property Get IdEspecialidad() As Long
   IdEspecialidad = ml_IdEspecialidad
End Property
Property Let TipoAccionDeAdmision(lValue As sghTipoAccionEmergenciaYHospitalizacion)
    ml_TipoAccionAdmision = lValue
End Property
Property Get TipoAccionDeAdmision() As sghTipoAccionEmergenciaYHospitalizacion
    TipoAccionDeAdmision = ml_TipoAccionAdmision
End Property

Property Let IdAtencionPadre(lValue As Long)
   ml_IdAtencionPadre = lValue
End Property
Property Get IdAtencionPadre() As Long
   IdAtencionPadre = ml_IdAtencionPadre
End Property
Sub CargarComboBoxes()
Dim sSQL As String
Dim smensaje As String

       mo_cmbIdDestinoAtencion.BoundColumn = "IdDestinoAtencion"
       mo_cmbIdDestinoAtencion.ListField = "DescripcionLarga"
       Select Case ml_TipoServicio
       Case 2
            Set mo_cmbIdDestinoAtencion.RowSource = mo_AdminAdmision.TiposDestinoAtencionSeleccionarDestinosDeConsultorioEmergencia
       Case 3
            Set mo_cmbIdDestinoAtencion.RowSource = mo_AdminAdmision.TiposDestinoAtencionSeleccionarDestinosDeHospitalizacion(sghSoloPacHospitalizados)
       End Select

       
       mo_cmbIdTipoReferenciaDestino.BoundColumn = "IdTipoReferencia"
       mo_cmbIdTipoReferenciaDestino.ListField = "DescripcionLarga"
       Set mo_cmbIdTipoReferenciaDestino.RowSource = mo_AdminServiciosComunes.TiposReferenciaSeleccionarTodos
       smensaje = smensaje + mo_AdminServiciosComunes.MensajeError
       
        
        
       mo_cmbIdTipoDiagnostico.BoundColumn = "IdSubclasificacionDx"
       mo_cmbIdTipoDiagnostico.ListField = "DescripcionLarga"
       Set mo_cmbIdTipoDiagnostico.RowSource = mo_AdminAdmision.ListarTipoDiagMortalidad
       
       
       mo_cmbCondicionAlta.BoundColumn = "IdCondicionAlta"
       mo_cmbCondicionAlta.ListField = "DescripcionLarga"
       Set mo_cmbCondicionAlta.RowSource = mo_AdminServiciosComunes.TiposCondicionAltaSeleccionarTodos
       smensaje = smensaje + mo_AdminServiciosComunes.MensajeError
        
       mo_cmbTipoAlta.BoundColumn = "IdTipoAlta"
       mo_cmbTipoAlta.ListField = "DescripcionLarga"
       Set mo_cmbTipoAlta.RowSource = mo_AdminServiciosComunes.TiposAltaSeleccionarTodos
       smensaje = smensaje + mo_AdminServiciosComunes.MensajeError
       
       If smensaje <> "" Then
           MsgBox smensaje, vbInformation, Me.Caption
       End If
       
        Me.ucDiagnosticosEgreso.TipoDiagnostico = sghHospitalizacionEgreso
        Me.ucDiagnosticosIngreso.BotonAgregarVisible1 = False
        Me.ucDiagnosticosIngreso.BotonQuitarVisible1 = False
        Me.ucDiagnosticosEgreso.IdListBarItem = mo_lnIdTablaLISTBARITEMS
        Me.ucDiagnosticoNacimiento.TipoDiagnostico = sghHospitalizacionNacimiento
        Me.ucDiagnosticoNacimiento.IdListBarItem = mo_lnIdTablaLISTBARITEMS
        Me.ucDiagnosticoComplicaciones.TipoDiagnostico = sghHospitalizacionComplicaciones
        Me.ucDiagnosticoComplicaciones.IdListBarItem = mo_lnIdTablaLISTBARITEMS
        Me.ucDiagnosticosMortalidad.TipoDiagnostico = sghHospitalizacionMortalidad
        Me.ucDiagnosticosMortalidad.IdListBarItem = mo_lnIdTablaLISTBARITEMS

        Me.ucDiagnosticosEgreso.ConfigurarComboBoxes
        Me.ucDiagnosticoNacimiento.ConfigurarComboBoxes
        Me.ucDiagnosticosMortalidad.ConfigurarComboBoxes
        Me.ucDiagnosticoComplicaciones.ConfigurarComboBoxes
        Me.ucNacimientoDetalle1.ConfigurarComboBoxes
        '
        '
        '
End Sub

Private Sub bntRevertirAlta_Click()
'GR 17012018
'Dim rsCuenta As ADODB.Recordset
'Set rsCuenta = mo_AdminServiciosComunes.RetornaEstadoCuenta(ml_idCuentaAtencion)
'
'    If rsCuenta.Fields!IdEstado = 11 Then
'        MsgBox "La cuenta tiene alta administrativa. Comunicarse con la cuenta de seguros N� Cuenta" & " " & ml_idCuentaAtencion, vbInformation, "ALERTA"
'    Else
'

'    End If
    validarAlta = False
    validarAlta = mo_reglasComunes.validarAltaadministrativa(ml_idCuentaAtencion)
    If validarAlta = True Then
        MsgBox "La cuenta tiene alta administrativa. Comunicarse con la Oficina de Seguros" & Chr(13) & "N� Cuenta: " & ml_idCuentaAtencion, vbInformation, "ALERTA"
        Exit Sub
    Else
        RevertirAlta.txtatencion = ml_IdAtencion
        RevertirAlta.txtidusuario = ml_IdUsuario
        RevertirAlta.Show 1
    End If

End Sub

Private Sub btnAgregarDiagnosticos_Click()
   ChequeaDxVSpacienteEdadSexo
    Dim a As String
    If Me.txtDiagnosticos.Text = "" Then
        MsgBox "Ingrese el Diagnostico", vbInformation, "Ingresar"
        Exit Sub
    End If
    
     If cmbIdTipoDiagnostico.Visible = True Then
        If cmbIdTipoDiagnostico.Text = "" Then
            MsgBox "Por favor ingrese el tipo de diagn�stico", vbInformation, "Diagn�sticos"
            Exit Sub
        End If
    End If
    
    If mrs_Diagnosticos.State = 0 Then Exit Sub
        If mrs_Diagnosticos.RecordCount > 0 Then
            mrs_Diagnosticos.MoveFirst
            Do While Not mrs_Diagnosticos.EOF
                If mrs_Diagnosticos!CodigoCIE10 = txtDiagnosticos.Tag Then
                    MsgBox "El Diagnostico ya existe", vbExclamation, "Alerta"
                    Exit Sub
                End If
                    mrs_Diagnosticos.MoveNext
            Loop
    End If

    With mrs_Diagnosticos
        .AddNew
        .Fields!IdDiagnostico = txtIdDiagnostico.Text
        .Fields!CodigoCIE10 = txtDiagnosticos.Tag
        .Fields!Descripcion = txtDiagnosticos.Text
        .Fields!idTipoDiagnostico = Val(mo_cmbIdTipoDiagnostico.BoundText)
        .Fields!TipoDx = Me.cmbIdTipoDiagnostico.Text
'           If txtidservicio.Text = 2 Then
'                mrs_Diagnosticos.Fields!idTipoDiagnostico = Val(mo_cmbIdTipoDiagnostico2.BoundText)
'                mrs_Diagnosticos.Fields!TipoDx = Me.cboEmergencia.Text
'            Else
'            End If
    End With
            mrs_Diagnosticos.MoveFirst
            txtDiagnosticos.Tag = ""
            txtIdDiagnostico.Text = ""
End Sub
Private Sub cmbIdTipoDiagnostico_Change()
 Dim combobox As String
    combobox = mo_cmbIdTipoDiagnostico.BoundText
    txtcombito.Text = combobox
End Sub
Sub ChequeaDxVSpacienteEdadSexo()
         Dim oDOPaciente As New doPacienteMQ
         Dim lbContinuar As Boolean
         lbContinuar = True
         If txtDiagnosticos.Tag <> "" And lbContinuar = True Then
             Dim oDODiagnostico As DODiagnostico
             If ml_IdListBarItem = sghOpcionGalenHos.sghRegistroAtencionCE Then
                Set oDODiagnostico = mo_AdminServiciosComunes.DiagnosticosSeleccionarPorCodigoCIE2004(txtDiagnosticos.Tag, False)
             Else
                Set oDODiagnostico = mo_AdminServiciosComunes.DiagnosticosSeleccionarPorCodigoCIE2004(txtDiagnosticos.Tag, True)
             End If
             If Not oDODiagnostico Is Nothing Then
                 txtIdDiagnostico.Text = oDODiagnostico.IdDiagnostico
                 txtDiagnosticos.Text = oDODiagnostico.Descripcion
                 If oDODiagnostico.Restriccion Then
                     If oDODiagnostico.idTipoSexo <> 0 Then
                         If Val(txtIdSexo.Text) <> oDODiagnostico.idTipoSexo Then
                             MsgBox "El diagn�stico no corresponde al sexo del paciente", vbInformation, "Validaci�n paciente"
                             txtIdDiagnostico.Text = ""
                             txtDiagnosticos.Text = ""
                             Exit Sub
                         End If
                         If Val(txtIdSexo.Text) = 1 And oDODiagnostico.Gestacion = True Then
                             MsgBox "El diagn�stico de gestaci�n no corresponde al sexo del paciente ", vbInformation, "Validaci�n paciente"
                             txtIdDiagnostico.Text = ""
                             txtDiagnosticos.Text = ""
                             Exit Sub
                         End If
                     End If
                     If ml_EdadPaciente < 3650 And oDODiagnostico.Gestacion = True Then
                         MsgBox "El diagn�stico de gestaci�n no corresponde a la edad del paciente ", vbInformation, "Validaci�n paciente"
                         txtIdDiagnostico.Text = ""
                             txtDiagnosticos.Text = ""
                         Exit Sub
                     End If
                     If (ml_EdadPaciente > oDODiagnostico.EdadMaxDias) Or (ml_EdadPaciente < oDODiagnostico.EdadMinDias) Then
                         MsgBox "El diagn�stico no corresponde a la edad del paciente (Edad m�nima " & oDODiagnostico.EdadMinDias & " d�as - Edad m�xima " & oDODiagnostico.EdadMaxDias & " d�as)", vbInformation, "Validaci�n paciente"
                         txtIdDiagnostico.Text = ""
                             txtDiagnosticos.Text = ""
                         Exit Sub
                     End If
                 End If
             Else
                txtIdDiagnostico.Text = ""
                txtDiagnosticos.Text = ""
             End If
       End If
      ' mo_Formulario.MarcarComoVacio txtIdDiagnosticos
End Sub

Private Sub btnBuscarDiagnosticos_Click()
  abrirdiagnostico
End Sub
Sub abrirdiagnostico()
  Dim oBusqueda As New SIGHNegocios.BuscaDiagnosticos
  Dim oDODiagnostico As DODiagnostico
    oBusqueda.MostrarFormulario
    If oBusqueda.BotonPresionado = sghAceptar Then
        BuscarDiagnosticos oBusqueda.IdRegistroSeleccionado
'        txtIdDiagnostico.Tag = oDODiagnostico.IdDiagnostico
    Else
    End If
    Set oBusqueda = Nothing
End Sub

Private Sub btnBuscarEstablecimientoDestino_Click()
    If cmbIdTipoReferenciaDestino.Text <> "" Then
       CompletarDatosDeEstablecimiento txtIdEstablecimientoDestino, lblNombreDestinoReferencia, mo_cmbIdTipoReferenciaDestino.BoundText
    End If
End Sub
Sub BuscarDiagnosticos(lnIdEmpleado As Long)
Dim oDOEmpleado As New DODiagnostico
Set oDOEmpleado = mo_AdminServiciosComunes.DiagnosticosSeleccionarPorId(lnIdEmpleado)
If Not oDOEmpleado Is Nothing Then

    txtIdDiagnostico.Text = oDOEmpleado.IdDiagnostico
    txtDiagnosticos.Tag = oDOEmpleado.CodigoCIE10
    txtDiagnosticos.Text = oDOEmpleado.Descripcion
End If
Set oDOEmpleado = Nothing
End Sub

Private Sub btnBuscarMedicosEgreso_Click()
    CompletarDatosDeMedicoEgreso txtIdMedicoEgreso, lblNombreMedicoEgreso, Val(Me.lblNombreServicioEgreso.Tag), "", CDate(Me.txtFechaEgreso.Text), Me.txtHoraEgreso.Text, ml_TipoServicio
End Sub
Private Sub btnImprimeFichaSIS_Click()
    If Me.txtFechaEgreso.Text <> sighEntidades.FECHA_VACIA_DMY Then
'        Dim oFua As New SIGHSis.clFUA
'        oFua.idCuentaAtencion = ml_idCuentaAtencion
'        oFua.lcNombrePc = mo_lcNombrePc
'        oFua.lnIdTablaLISTBARITEMS = mo_lnIdTablaLISTBARITEMS
'        oFua.idUsuario = ml_idUsuario
'        oFua.EsAltaMedica = True
'        oFua.MostrarFormulario
'        Set oFua = Nothing
        '
        Dim ml_FuaTipoAnexo2015 As Integer
        Dim oFua As New SIGHSis.clFUA
        oFua.idCuentaAtencion = ml_idCuentaAtencion
        oFua.lcNombrePc = mo_lcNombrePc
        oFua.lnIdTablaLISTBARITEMS = mo_lnIdTablaLISTBARITEMS
        oFua.IdUsuario = ml_IdUsuario
        oFua.EsAltaMedica = True
        oFua.IdServicio = CLng(Me.txtIdServicioEgreso.Tag)
        oFua.MostrarFormulario
        Set oFua = Nothing
    Else
        MsgBox "A�n no se GRABO el ALTA MEDICA", vbInformation, Me.Caption
    End If
End Sub
Private Sub ImpresionAlta()
  Select Case ml_TipoServicio
    Case sghHospitalizacion
        Dim oRptHistoriaClinicaHosp As New SIGHReportes.clHistoriaClinicaHosp
        oRptHistoriaClinicaHosp.IdAtencion = Me.IdAtencion
'       txtcuenta.Text = Me.IdAtencion
'       oRptHistoriaClinicaHosp.idCuentaAtencion = Me.txtnrocuenta.Text
        oRptHistoriaClinicaHosp.CrearReportesEpicrisisEmergencia (Me.IdAtencion)
'        Me.hwnd , Mid(cmbIdTipoEdad.Text, InStr(cmbIdTipoEdad.Text, "=") + 1)
        Set oRptHistoriaClinicaHosp = Nothing
        Me.Visible = True
      
      
    Case sghEmergenciaConsultorios
      Dim oRptHistoriaClinicaHosp1 As New SIGHReportes.clHistoriaClinicaHosp
      oRptHistoriaClinicaHosp1.IdAtencion = Me.IdAtencion
'      txtcuenta.Text = Me.IdAtencion
'      oRptHistoriaClinicaHosp.idCuentaAtencion = Me.txtnrocuenta.Text
      'oRptHistoriaClinicaHosp1.CrearReportesInformeAlta (Me.IdAtencion)
      oRptHistoriaClinicaHosp1.CrearReportesEpicrisisEmergencia (Me.IdAtencion)
'                              Me.hwnd, Mid(cmbIdTipoEdad.Text, InStr(cmbIdTipoEdad.Text, "=") + 1)

      Set oRptHistoriaClinicaHosp1 = Nothing
      Me.Visible = True
'
'    sghEmergenciaObservacion
    Case sghEmergenciaObservacion
      Dim oRptHistoriaClinicaHosp2 As New SIGHReportes.clHistoriaClinicaHosp
      oRptHistoriaClinicaHosp2.IdAtencion = Me.IdAtencion
'      txtcuenta.Text = Me.IdAtencion
'      oRptHistoriaClinicaHosp.idCuentaAtencion = Me.txtnrocuenta.Text
      oRptHistoriaClinicaHosp2.CrearReportesInformeAlta (Me.IdAtencion)
'                              Me.hwnd, Mid(cmbIdTipoEdad.Text, InStr(cmbIdTipoEdad.Text, "=") + 1)

      Set oRptHistoriaClinicaHosp2 = Nothing
      Me.Visible = False
      

  End Select
End Sub
Private Sub PapeletaAlta()

Select Case ml_TipoServicio
    Case sghHospitalizacion
      Dim oRptHistoriaClinicaHosp As New SIGHReportes.clHistoriaClinicaHosp
      oRptHistoriaClinicaHosp.IdAtencion = Me.IdAtencion
      oRptHistoriaClinicaHosp.CrearReportesPapeletaAlta (Me.IdAtencion)
      Me.Visible = False
      
    Case sghEmergenciaConsultorios
      Dim oRptHistoriaClinicaHosp1 As New SIGHReportes.clHistoriaClinicaHosp
      oRptHistoriaClinicaHosp1.IdAtencion = Me.IdAtencion
      oRptHistoriaClinicaHosp1.CrearReportesPapeletaAlta (Me.IdAtencion)
      Set oRptHistoriaClinicaHosp1 = Nothing
      Me.Visible = False
'
    Case sghEmergenciaObservacion
      Dim oRptHistoriaClinicaHosp2 As New SIGHReportes.clHistoriaClinicaHosp
      oRptHistoriaClinicaHosp2.IdAtencion = Me.IdAtencion
      oRptHistoriaClinicaHosp2.CrearReportesPapeletaAlta (Me.IdAtencion)
      Set oRptHistoriaClinicaHosp2 = Nothing
      Me.Visible = False
  End Select
End Sub
Private Sub btnMedicoRespNacimiento_Click()
    'Buscar� M�dicos por Especialidad y no los Programados, porque no se sabe la Fecha/hora Nacimiento
    CompletarDatosDeMedico Me.txtIdMedicoNacimiento, Me.lblNombreMedicoNacimiento, 0, "", ml_ldFechaIngreso, ml_lcHoraIngreso, 0
End Sub
Sub validarboton()
If btnAceptar.Enabled = False Then
    btnPapeleta.Visible = True
     mo_Formulario.HabilitarDeshabilitar Me.btnPapeleta, True
Else
    btnPapeleta.Visible = True
End If
End Sub

Private Sub btnPapeleta_Click()
PapeletaAlta
End Sub

Private Sub btnQuitarDiagnosticos_Click()
    eliminarregistro
End Sub
Sub eliminarregistro()
    If mrs_Diagnosticos.State = 0 Then Exit Sub
        If mrs_Diagnosticos.RecordCount > 0 Then
            If MsgBox("�Desea eliminar el diagn�stico seleccionado?", vbYesNo, "Eliminar diagn�sticos") = vbYes Then
                On Error Resume Next
                    If mrs_Diagnosticos.RecordCount > 0 Then
                            With mrs_Diagnosticos
                                If Not .EOF And Not .BOF Then
                                    .Delete
                                    .Update
                                End If
                            End With
                    End If
                Set grdDiagnosticosMortalidad.DataSource = mrs_Diagnosticos
         End If
    End If
        EliminarDiagMortalidad
        cargargrillasDiagMortalidad
End Sub
Private Function EliminarDiagMortalidad() As Boolean
Dim odatos As New ReglasAdmision
    If txtIdDiagnostico.Text <> "" Then
        EliminarDiagMortalidad = odatos.DiagEliminarMortalidad(CLng(txtInter.Text), Me.idCuentaAtencion)   'mrs_Diagnosticos
        ms_MensajeError = odatos.MensajeError
    End If
End Function
Sub LimpiarDatos()
    On Error GoTo errLimp
    With mrs_Diagnosticos
       If .RecordCount > 0 Then
          .MoveFirst
          Do While Not .EOF
             .Delete
             .Update
             .MoveNext
          Loop
       End If
    End With
errLimp:
End Sub
Sub GenerarRecordsetTemporal()
    With mrs_Diagnosticos
        On Error Resume Next
            mrs_Diagnosticos.MoveFirst
            Do While Not mrs_Diagnosticos.EOF
                .Fields.Append "IdAtencionDiagnostico", adInteger
                .Fields.Append "IdDiagnostico", adVarChar, 255
                .Fields.Append "CodigoCIE10", adVarChar, 7
                .Fields.Append "Descripcion", adVarChar, 255
                .Fields.Append "IdTipoDiagnostico", adInteger
                .Fields.Append "TipoDx", adVarChar, 255

                .CursorType = adOpenKeyset
                .LockType = adLockOptimistic
                .Open
            mrs_Diagnosticos.MoveNext
            Loop
    End With
    Set Me.grdDiagnosticosMortalidad.DataSource = mrs_Diagnosticos
End Sub

Private Sub cmbCondicionAlta_Click()
        Me.TabEgresos.TabVisible(3) = Val(mo_cmbCondicionAlta.BoundText) = 4
        
        If mo_CuentasAtencion.IdEstado <> 1 Then
                  btnAgregarDiagnosticos.Enabled = False
                  btnQuitarDiagnosticos.Enabled = False
        Else
                  btnAgregarDiagnosticos.Enabled = True
                  btnQuitarDiagnosticos.Enabled = True
        End If
                
End Sub
Private Sub cmbTipoAlta_Click()
    Select Case ml_TipoServicio
        Case sghHospitalizacion
    
        If mo_cmbTipoAlta.BoundText = "2" Then
            mo_cmbIdDestinoAtencion.BoundText = 30
            mo_cmbTipoAlta.BoundText = 2
            mo_Formulario.HabilitarDeshabilitar txtratamiento, False
            mo_Formulario.HabilitarDeshabilitar txtpronostico, False
            mo_Formulario.HabilitarDeshabilitar txtEnfermedadActual, False
            Else
            mo_Formulario.HabilitarDeshabilitar txtratamiento, True
            mo_Formulario.HabilitarDeshabilitar txtpronostico, True
            mo_Formulario.HabilitarDeshabilitar txtEnfermedadActual, True
           
        End If
        
     
        
        
        Case sghEmergenciaConsultorios
         If mo_cmbTipoAlta.BoundText = "2" Then
            mo_cmbIdDestinoAtencion.BoundText = 20
            mo_cmbTipoAlta.BoundText = 2
            'PJLLE 23022017
            mo_Formulario.HabilitarDeshabilitar txtpronostico, False
            Else
            mo_Formulario.HabilitarDeshabilitar txtpronostico, True
         End If
         mo_Formulario.HabilitarDeshabilitar txtratamiento, True
         mo_Formulario.HabilitarDeshabilitar txtEnfermedadActual, True
         ValidarTopico2
        Case sghEmergenciaObservacion
        If mo_cmbTipoAlta.BoundText = "2" Then
            mo_cmbIdDestinoAtencion.BoundText = 20
            mo_cmbTipoAlta.BoundText = 2
            mo_Formulario.HabilitarDeshabilitar txtpronostico, False
        Else
            mo_Formulario.HabilitarDeshabilitar txtpronostico, True
        End If
        mo_Formulario.HabilitarDeshabilitar txtratamiento, True
        
    End Select
End Sub

Private Sub cmdBuscaCamaEgreso_Click()
Dim oBusqueda As New CamasBusqueda
Dim oDOCama As New DOCama
Dim oConexion As New Connection
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    oBusqueda.idTipoServicio = ml_TipoServicio
    oBusqueda.IdServicio = Val(txtIdServicioEgreso.Tag)
    oBusqueda.Show 1
    
    If oBusqueda.BotonPresionado = sghAceptar Then
        Set oDOCama = mo_AdminHoteleria.CamasSeleccionarPorId(oBusqueda.IdRegistroSeleccionado, oConexion)
        If Not oDOCama Is Nothing Then
            If oDOCama.IdPaciente = mo_Atenciones.IdPaciente Or oDOCama.IdPaciente = 0 Then
                Me.txtNroCamaEgreso.Text = oDOCama.Codigo
                Me.txtNroCamaEgreso.Tag = oDOCama.idCama
            Else
                MsgBox "La cama seleccionada no puede usarla", vbInformation, Me.Caption
            End If
        End If
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oBusqueda = Nothing
End Sub

Private Sub btnEpicrisis_Click()
  ImpresionAlta
End Sub

Private Sub Form_Unload(Cancel As Integer)
    Me.Visible = False
    LimpiarVariablesDeMemoria
End Sub
Private Sub grdDiagnosticosMortalidad_Click()
Dim ml_IdAtencionDiagnostico As Long
Dim ml_IdDiagnostico As Long
Dim rsDiagMortalidad As Recordset

Set rsDiagMortalidad = grdDiagnosticosMortalidad.DataSource
    On Error Resume Next
    ml_IdAtencionDiagnostico = rsDiagMortalidad("IdAtencionDiagnostico")
    ml_IdDiagnostico = rsDiagMortalidad("IdDiagnostico")
    
    txtInter.Text = ml_IdAtencionDiagnostico
    txtIdDiagnostico.Text = ml_IdDiagnostico
End Sub
Private Sub grdDiagnosticosMortalidad_InitializeLayout(ByVal Context As UltraGrid.Constants_Context, ByVal Layout As UltraGrid.SSLayout)
        grdDiagnosticosMortalidad.Bands(0).Columns("IdAtencionDiagnostico").Hidden = True
        grdDiagnosticosMortalidad.Bands(0).Columns("IdDiagnostico").Hidden = True
        grdDiagnosticosMortalidad.Bands(0).Columns("IdTipoDiagnostico").Hidden = True
        grdDiagnosticosMortalidad.Bands(0).Columns("CodigoCIE10").Header.Caption = "Codigo"
        grdDiagnosticosMortalidad.Bands(0).Columns("CodigoCIE10").Width = 1000
        grdDiagnosticosMortalidad.Bands(0).Columns("CodigoCIE10").Activation = ssActivationActivateNoEdit
        grdDiagnosticosMortalidad.Bands(0).Columns("Descripcion").Header.Caption = "Descripci�n"
        grdDiagnosticosMortalidad.Bands(0).Columns("Descripcion").Width = 7200
        grdDiagnosticosMortalidad.Bands(0).Columns("Descripcion").Activation = ssActivationActivateNoEdit
        grdDiagnosticosMortalidad.Bands(0).Columns("TipoDx").Header.Caption = "TipoDx"
        grdDiagnosticosMortalidad.Bands(0).Columns("TipoDx").Width = 2000
        mo_Apariencia.ConfigurarFilasBiColores grdDiagnosticosMortalidad, 1
        
        
End Sub

Private Sub lblNombreMedicoEgreso_KeyDown(KeyCode As Integer, Shift As Integer)
   mo_Teclado.RealizarNavegacion KeyCode, lblNombreMedicoEgreso
   AdministrarKeyPreview KeyCode

End Sub

Private Sub lblNombreMedicoEgreso_KeyPress(KeyAscii As Integer)
    If KeyAscii = 13 Then
        lbUltimaTeclaPulsoENTER = True
    Else
        lbUltimaTeclaPulsoENTER = False
    End If

End Sub

Private Sub lblNombreMedicoEgreso_LostFocus()
    If Me.txtFechaEgreso.Text <> sighEntidades.FECHA_VACIA_DMY Then
    If lbUltimaTeclaPulsoENTER = True Then
       lbUltimaTeclaPulsoENTER = False
       CompletarDatosDeMedicoEgreso txtIdMedicoEgreso, lblNombreMedicoEgreso, Val(Me.lblNombreServicioEgreso.Tag), lblNombreMedicoEgreso.Text, CDate(Me.txtFechaEgreso.Text), Me.txtHoraEgreso.Text, ml_TipoServicio
    End If
    mo_Formulario.MarcarComoVacio lblNombreMedicoEgreso
    End If
End Sub

Private Sub txtHoraEgreso_Change()
   If mi_Opcion = sghAgregar Then
      lblNombreMedicoEgreso.Text = ""
      txtIdMedicoEgreso.Text = ""
   End If
End Sub

Private Sub cmbCondicionAlta_KeyDown(KeyCode As Integer, Shift As Integer)
   mo_Teclado.RealizarNavegacion KeyCode, cmbCondicionAlta
AdministrarKeyPreview KeyCode
End Sub


Private Sub cmbCondicionAlta_LostFocus()
    If cmbCondicionAlta.Text <> "" Then
       mo_cmbCondicionAlta.BoundText = Val(Split(cmbCondicionAlta.Text, " = ")(0))
    End If
    mo_Formulario.MarcarComoVacio cmbCondicionAlta
    If txtHoraEgreso <> sighEntidades.HORA_VACIA_HM Then
        On Error Resume Next
        If mo_cmbCondicionAlta.BoundText <> "4" Then
           ucDiagnosticosEgreso.SetFocus
        Else
           'fallecido
'           ucDiagnosticosEgreso.LimpiarDatos
           TabEgresos.Tab = 3
           ucDiagnosticosMortalidad.SetFocus
  
        End If
    End If
End Sub

Private Sub cmbCondicionAlta_KeyPress(KeyAscii As Integer)
   If Not mo_Teclado.CodigoAsciiEsEspecial(KeyAscii) Then
       If Not mo_Teclado.CodigoAsciiEsNumero(KeyAscii) Then
           KeyAscii = 0
       End If
   End If
End Sub
Private Sub cmbIdDestinoAtencion_Click()
Dim sCodigoDestino As String
    If cmbIdDestinoAtencion.Text <> "" Then
       sCodigoDestino = Trim(Split(cmbIdDestinoAtencion.Text, " = ")(0))
    Else
       sCodigoDestino = " "
    End If
    If sCodigoDestino <> "R" And sCodigoDestino <> "C" Then
        mo_cmbIdTipoReferenciaDestino.BoundText = ""
        Me.txtIdEstablecimientoDestino.Tag = ""
        Me.txtIdEstablecimientoDestino = ""
        Me.lblNombreDestinoReferencia = ""
        txtReferenciaD.Text = ""
    Else
        mo_cmbIdTipoReferenciaDestino.BoundText = "1"
    End If
    HabilitarFrameDestino False
    '
    cmbTipoAlta.Text = ""
    cmbCondicionAlta.Text = ""
    If ml_IdFuenteFinanciamiento = sghFuenteFinanciamiento.sghFFSIS Then
    If mo_cmbIdDestinoAtencion.BoundText = 11 Or mo_cmbIdDestinoAtencion.BoundText = 21 Then
           btnImprimeFichaSIS.Enabled = False
           btnImprimeFichaSIS.Visible = False
    Else
          btnImprimeFichaSIS.Enabled = True
          btnImprimeFichaSIS.Visible = True
           
    End If
    End If
'    Select Case sCodigoDestino
'    Case "R"
'        HabilitarFrameDestino True
'        Me.fraDatosReferenciaDestino = "Refer.Destino"
'        Me.lblIdTipoReferenciaDestino = "Tipo Referencia"
'        Me.lblIdEstablecimientoDestino = "Estab.Refer"
'        mo_cmbTipoAlta.BoundText = "4"
'    Case "C"
'        HabilitarFrameDestino True
'        Me.fraDatosReferenciaDestino = "Contraref.Destino"
'        Me.lblIdTipoReferenciaDestino = "Tipo Contraref"
'        Me.lblIdEstablecimientoDestino = "Estab. Contraref"
'        mo_cmbTipoAlta.BoundText = "4"
'    Case "M", "U"
'        mo_cmbCondicionAlta.BoundText = "4"
'    Case "O"
'        lblFechaAlta.Caption = "Fecha traslado"
'        lblFechaEgresoAdm.Visible = False
'        txtFechaEgresoAdm.Visible = False
'        txtHoraEgresoAdm.Visible = False
'        mo_cmbTipoAlta.BoundText = "5"
'    Case "H"
'        lblFechaAlta.Caption = "Fecha traslado"
'        lblFechaEgresoAdm.Visible = False
'        txtFechaEgresoAdm.Visible = False
'        txtHoraEgresoAdm.Visible = False
'        mo_cmbTipoAlta.BoundText = "6"
'    Case "D"
'        mo_cmbTipoAlta.BoundText = "1"
'    Case "F"
'        mo_cmbTipoAlta.BoundText = "3"
'    Case Else
'        lblFechaAlta.Caption = "Fecha alta"
'        lblFechaEgresoAdm.Visible = True
'        txtFechaEgresoAdm.Visible = True
'        txtHoraEgresoAdm.Visible = True
'    End Select

'Actualizado 16102014
     lblNroActaDef.Visible = False
     txtNroActaDef.Visible = False
    Select Case sCodigoDestino
    Case "D"
        lblFechaAlta.Caption = "Fecha Alta" ' A.Ya�ez 14/10/2014
        txtFechaEgresoAdm.Visible = False 'A.Ya�ez 14/10/2014
        txtHoraEgresoAdm.Visible = False 'A.Ya�ez 14/10/2014
    Case "R"
        HabilitarFrameDestino True
        Me.fraDatosReferenciaDestino = "Refer.Destino"
        Me.lblIdTipoReferenciaDestino = "Tipo Referencia"
        Me.lblIdEstablecimientoDestino = "Estab.Refer"
        mo_cmbTipoAlta.BoundText = "4"
        txtFechaEgresoAdm.Visible = False 'A.Ya�ez 14/10/2014
        txtHoraEgresoAdm.Visible = False 'A.Ya�ez 14/10/2014
    Case "C"
        HabilitarFrameDestino True
        Me.fraDatosReferenciaDestino = "Contraref.Destino"
        Me.lblIdTipoReferenciaDestino = "Tipo Contraref"
        Me.lblIdEstablecimientoDestino = "Estab. Contraref"
        mo_cmbTipoAlta.BoundText = "4"
        txtFechaEgresoAdm.Visible = False 'A.Ya�ez 14/10/2014
        txtHoraEgresoAdm.Visible = False 'A.Ya�ez 14/10/2014
    Case "M", "U"
        mo_cmbCondicionAlta.BoundText = "4"
        txtFechaEgresoAdm.Visible = False 'A.Ya�ez 14/10/2014
        txtHoraEgresoAdm.Visible = False 'A.Ya�ez 14/10/2014
        lblNroActaDef.Visible = True
        txtNroActaDef.Visible = True
    Case "O"
        lblFechaAlta.Caption = "Fecha Traslado"
        lblFechaEgresoAdm.Visible = False
        txtFechaEgresoAdm.Visible = False 'A.Ya�ez 14/10/2014
        txtHoraEgresoAdm.Visible = False 'A.Ya�ez 14/10/2014
        mo_cmbTipoAlta.BoundText = "5"
    Case "H"
        lblFechaAlta.Caption = "Fecha Traslado"
        lblFechaEgresoAdm.Visible = False
        txtFechaEgresoAdm.Visible = False 'A.Ya�ez 14/10/2014
        txtHoraEgresoAdm.Visible = False 'A.Ya�ez 14/10/2014
        mo_cmbTipoAlta.BoundText = "6"
   
    Case "D"
        mo_cmbTipoAlta.BoundText = "1"
        txtFechaEgresoAdm.Visible = False 'A.Ya�ez 14/10/2014
        txtHoraEgresoAdm.Visible = False 'A.Ya�ez 14/10/2014
    Case "F"
        mo_cmbTipoAlta.BoundText = "3"
        txtFechaEgresoAdm.Visible = False 'A.Ya�ez 14/10/2014
        txtHoraEgresoAdm.Visible = False 'A.Ya�ez 14/10/2014
    Case Else
        lblFechaAlta.Caption = "Fecha Alta"
        lblFechaEgresoAdm.Visible = True
        txtFechaEgresoAdm.Visible = True
        txtHoraEgresoAdm.Visible = True
    End Select


End Sub
Sub HabilitarFrameDestino(bValue As Boolean)
        mo_Formulario.HabilitarDeshabilitar fraDatosReferenciaDestino, bValue
        mo_Formulario.HabilitarDeshabilitar fraDatosReferenciaDestino, bValue
        mo_Formulario.HabilitarDeshabilitar lblIdTipoReferenciaDestino, bValue
        mo_Formulario.HabilitarDeshabilitar cmbIdTipoReferenciaDestino, bValue
        mo_Formulario.HabilitarDeshabilitar lblIdEstablecimientoDestino, bValue
        mo_Formulario.HabilitarDeshabilitar Me.txtReferenciaD, bValue
End Sub

Private Sub cmbIdDestinoAtencion_KeyDown(KeyCode As Integer, Shift As Integer)
   mo_Teclado.RealizarNavegacion KeyCode, cmbIdDestinoAtencion
   AdministrarKeyPreview KeyCode
End Sub


Private Sub cmbIdDestinoAtencion_LostFocus()
Dim oDOTipoDestinoAtencion As New DOTipoDestinoAtencion
Dim lcValorP As String
Dim lnIdUsuarioMedico As Long
Dim oDoMedico As New DOMedico
Dim oMedicosEspecialidad As New Collection
Dim oDOEmpleado As New DOEmpleado
Dim oMedicoEspecialidad As New MedicosEspecialidad
Dim oDoMedicoEspecialidad As New DOMedicoEspecialidad
Dim oRsTmp As New Recordset
Dim rsMedicoEspecialidad As New Recordset
Dim lbMismaEspecialidad As Boolean
Dim oConexion As New Connection
        oConexion.CursorLocation = adUseClient
        oConexion.CommandTimeout = 300
        oConexion.Open sighEntidades.CadenaConexion
'Dim oDOTipoDestinoAtencion As New DOTipoDestinoAtencion
'Dim lcValorP As String
    
    If cmbIdDestinoAtencion.Text <> "" Then
         Set oDOTipoDestinoAtencion = mo_AdminAdmision.TiposDestinoAtencionSeleccionarPorCodigo(Trim(Split(cmbIdDestinoAtencion.Text, " = ")(0)), ml_TipoServicio, cmbIdDestinoAtencion.Text) 'PJLLE 03042017
         If oDOTipoDestinoAtencion.IdDestinoAtencion <> 0 Then
             mo_cmbIdDestinoAtencion.BoundText = oDOTipoDestinoAtencion.IdDestinoAtencion
        End If
    End If
    If cmbIdDestinoAtencion.Text <> "" Then
      If txtFechaEgreso.Text = sighEntidades.FECHA_VACIA_DMY Or Not (IsDate(txtFechaEgreso.Text)) Then txtFechaEgreso.Text = lcBuscaParametro.RetornaFechaServidorSQL
      
'      If txtHoraEgreso.Text = sighentidades.HORA_VACIA_HM Or Not (IsDate(txtHoraEgreso.Text)) Then txtHoraEgreso.Text = lcBuscaParametro.RetornaHoraServidorSQL
      'Modificado Yamill 08092014
      If txtHoraEgreso.Text = sighEntidades.HORA_VACIA_HM Or Not (IsDate(txtHoraEgreso.Text)) Then txtHoraEgreso.Text = lcBuscaParametro.RetornaHoraServidorSQLserverFormatoGalenhos
      
      '
      
            'Yamill Palomino
      
      'si el usuario de login es medico
        'si la especialidad del usuario medico es igual a la especialidad dond esta siendo atendido
            'cargamos los datos del usuario al medico de egreso
        'sino
            'limpiamos
        'sino
      'sino
        
       Set oRsTmp = mo_ReglasDeProgMedica.MedicosXidEmpleado(ml_IdUsuario, oConexion)
       If oRsTmp.RecordCount > 0 Then
            lnIdUsuarioMedico = oRsTmp.Fields!idMedico
            If mo_AdminProgramacion.MedicosSeleccionarPorId(lnIdUsuarioMedico, oDoMedico, oDOEmpleado, oMedicosEspecialidad, oConexion) Then
                Set oMedicoEspecialidad.Conexion = oConexion
                Set rsMedicoEspecialidad = oMedicoEspecialidad.SeleccionarPorMedico(lnIdUsuarioMedico)
                lbMismaEspecialidad = False
                If rsMedicoEspecialidad.RecordCount > 0 Then
                   rsMedicoEspecialidad.MoveFirst
                   If Me.lblNombreServicioEgreso.Tag <> "" Then
                        rsMedicoEspecialidad.Find "IdEspecialidad=" & Val(Me.lblNombreServicioEgreso.Tag)
                   Else
                        rsMedicoEspecialidad.Find "IdEspecialidad=" & ml_IdEspecialidad
                   End If
                   If Not rsMedicoEspecialidad.EOF Then
                      lbMismaEspecialidad = True
                   End If
                End If
                If lbMismaEspecialidad Then
                    txtIdMedicoEgreso.Text = oDOEmpleado.CodigoPlanilla
                    txtIdMedicoEgreso.Tag = oDoMedico.idMedico
                    lblNombreMedicoEgreso = oDOEmpleado.ApellidoPaterno + " " + oDOEmpleado.ApellidoMaterno + " " + oDOEmpleado.Nombres
                Else
                   ' Me.lblNombreMedicoEgreso = ""
                   ' txtIdMedicoEgreso.Text = ""
                End If
            End If
        Else
           ' Me.lblNombreMedicoEgreso = ""
           ' txtIdMedicoEgreso.Text = ""
        End If
        
        '
      
      If txtHoraEgreso.Text = sighEntidades.HORA_VACIA_HM Or Not (IsDate(txtHoraEgreso.Text)) Then txtHoraEgreso.Text = lcBuscaParametro.RetornaHoraServidorSQLserverFormatoGalenhos
      '
      If cmbTipoAlta.Text = "" Then                                     'debb-06-03-2012
         lcValorP = wxParametro290
         If Val(lcValorP) > 0 Then
            mo_cmbTipoAlta.BoundText = lcValorP
         End If
      End If
      '
      If cmbCondicionAlta.Text = "" Then                                'debb-06-03-2012
         lcValorP = wxParametro291
         If Val(lcValorP) > 0 Then
            mo_cmbCondicionAlta.BoundText = lcValorP
         End If
      End If
      '
      lcValorP = wxParametro292              'debb-06-03-2012
      If Val(lcValorP) > 0 Then
         ucDiagnosticosEgreso.TipoDxDefault lcValorP
      End If
      '
    End If
    mo_Formulario.MarcarComoVacio cmbIdDestinoAtencion
    Set oDOTipoDestinoAtencion = Nothing
    Set oMedicosEspecialidad = Nothing
    Set oDOTipoDestinoAtencion = Nothing
    Set oDOEmpleado = Nothing
    Set oDoMedico = Nothing
    Set oMedicoEspecialidad = Nothing
    Set oDoMedicoEspecialidad = Nothing
    Set oRsTmp = Nothing
    Set rsMedicoEspecialidad = Nothing
    Set oConexion = Nothing

End Sub

Private Sub cmbIdDestinoAtencion_KeyPress(KeyAscii As Integer)
   If Not mo_Teclado.CodigoAsciiEsEspecial(KeyAscii) Then
       If Not mo_Teclado.CodigoAsciiEsLetra(KeyAscii) Then
           KeyAscii = 0
       End If
   End If
End Sub


Private Sub cmbIdTipoReferenciaDestino_KeyDown(KeyCode As Integer, Shift As Integer)
   mo_Teclado.RealizarNavegacion KeyCode, cmbIdTipoReferenciaDestino
AdministrarKeyPreview KeyCode
End Sub


Private Sub cmbIdTipoReferenciaDestino_LostFocus()
   If cmbIdTipoReferenciaDestino.Text <> "" Then
       mo_cmbIdTipoReferenciaDestino.BoundText = Val(Split(cmbIdTipoReferenciaDestino.Text, " = ")(0))
   End If
   mo_Formulario.MarcarComoVacio cmbIdTipoReferenciaDestino
End Sub

Private Sub cmbIdTipoReferenciaDestino_KeyPress(KeyAscii As Integer)
   If Not mo_Teclado.CodigoAsciiEsEspecial(KeyAscii) Then
       If Not mo_Teclado.CodigoAsciiEsNumero(KeyAscii) Then
           KeyAscii = 0
       End If
   End If
End Sub

Private Sub cmbTipoAlta_KeyDown(KeyCode As Integer, Shift As Integer)
   mo_Teclado.RealizarNavegacion KeyCode, cmbTipoAlta
AdministrarKeyPreview KeyCode
End Sub


Private Sub cmbTipoAlta_LostFocus()
   If cmbTipoAlta.Text <> "" Then
       mo_cmbTipoAlta.BoundText = Val(Split(cmbTipoAlta.Text, " = ")(0))
   End If
   mo_Formulario.MarcarComoVacio cmbTipoAlta
End Sub

Private Sub cmbTipoAlta_KeyPress(KeyAscii As Integer)
   If Not mo_Teclado.CodigoAsciiEsEspecial(KeyAscii) Then
       If Not mo_Teclado.CodigoAsciiEsNumero(KeyAscii) Then
           KeyAscii = 0
       End If
   End If
End Sub
Private Sub Form_Initialize()
    Set mo_cmbIdDestinoAtencion.MiComboBox = cmbIdDestinoAtencion
    Set mo_cmbIdTipoReferenciaDestino.MiComboBox = cmbIdTipoReferenciaDestino
    Set mo_cmbCondicionAlta.MiComboBox = cmbCondicionAlta
    Set mo_cmbTipoAlta.MiComboBox = cmbTipoAlta
    Set mo_cmbIdTipoDiagnostico.MiComboBox = cmbIdTipoDiagnostico
End Sub

Private Sub txtFechaEgreso_KeyDown(KeyCode As Integer, Shift As Integer)
   mo_Teclado.RealizarNavegacion KeyCode, txtFechaEgreso
   AdministrarKeyPreview KeyCode
End Sub


Private Sub txtFechaEgreso_LostFocus()
       If txtFechaEgreso <> sighEntidades.FECHA_VACIA_DMY Then
            If Not esfecha(txtFechaEgreso, "DD/MM/AAAA") Then
                MsgBox "La fecha ingresada no es v�lida", vbInformation, Me.Caption
                 txtFechaEgreso = sighEntidades.FECHA_VACIA_DMY
            End If
        End If
        
        mo_Formulario.MarcarComoVacio txtFechaEgreso
End Sub

Private Sub txtFechaEgreso_KeyPress(KeyAscii As Integer)
   If Not mo_Teclado.CodigoAsciiEsEspecial(KeyAscii) Then
       If Not mo_Teclado.CodigoAsciiEsParaFecha(KeyAscii) Then
           KeyAscii = 0
       End If
   End If
End Sub


Private Sub txtFechaEgresoAdm_KeyDown(KeyCode As Integer, Shift As Integer)
        
        mo_Teclado.RealizarNavegacion KeyCode, txtFechaEgresoAdm
        AdministrarKeyPreview KeyCode
End Sub


Private Sub txtFechaEgresoAdm_LostFocus()
       If txtFechaEgresoAdm <> sighEntidades.FECHA_VACIA_DMY Then
            If Not esfecha(txtFechaEgresoAdm, "DD/MM/AAAA") Then
                MsgBox "La fecha ingresada no es v�lida", vbInformation, Me.Caption
                 txtFechaEgresoAdm = sighEntidades.FECHA_VACIA_DMY
            End If
        End If
           
   mo_Formulario.MarcarComoVacio txtFechaEgresoAdm
End Sub

Private Sub txtFechaEgresoAdm_KeyPress(KeyAscii As Integer)
   If Not mo_Teclado.CodigoAsciiEsEspecial(KeyAscii) Then
       If Not mo_Teclado.CodigoAsciiEsParaFecha(KeyAscii) Then
           KeyAscii = 0
       End If
   End If
End Sub

Private Sub txtIdDiagnostico_KeyPress(KeyAscii As Integer)
   If Not mo_Teclado.CodigoAsciiEsEspecial(KeyAscii) Then
        If Not mo_Teclado.CodigoAsciiEsCIE10(KeyAscii) Then
           KeyAscii = 0
       End If
   End If
End Sub



Private Sub txtHoraEgreso_KeyDown(KeyCode As Integer, Shift As Integer)
    mo_Teclado.RealizarNavegacion KeyCode, txtHoraEgreso
    AdministrarKeyPreview KeyCode
End Sub


Private Sub txtHoraEgreso_LostFocus()
        If txtHoraEgreso <> sighEntidades.HORA_VACIA_HM Then
            If Not sighEntidades.ValidaHora(txtHoraEgreso) Then
                MsgBox "La hora ingresada no es correcta", vbInformation, Me.Caption
                txtHoraEgreso = sighEntidades.HORA_VACIA_HM
            End If
        End If
        mo_Formulario.MarcarComoVacio txtHoraEgreso
        Me.lblNombreMedicoEgreso.SetFocus
End Sub

Private Sub txtHoraEgreso_KeyPress(KeyAscii As Integer)
   If Not mo_Teclado.CodigoAsciiEsEspecial(KeyAscii) Then
       If Not mo_Teclado.CodigoAsciiEsParaHora(KeyAscii) Then
           KeyAscii = 0
       End If
   End If
End Sub

Private Sub txtHoraEgresoAdm_KeyDown(KeyCode As Integer, Shift As Integer)
    mo_Teclado.RealizarNavegacion KeyCode, txtHoraEgresoAdm
    AdministrarKeyPreview KeyCode
End Sub


Private Sub txtHoraEgresoAdm_LostFocus()
        
        If txtHoraEgresoAdm <> sighEntidades.HORA_VACIA_HM Then
            If Not sighEntidades.ValidaHora(txtHoraEgresoAdm) Then
                MsgBox "La hora ingresada no es correcta", vbInformation, Me.Caption
                 txtHoraEgresoAdm.Text = sighEntidades.HORA_VACIA_HM
            End If
        End If
        
        mo_Formulario.MarcarComoVacio txtHoraEgresoAdm
End Sub

Private Sub txtHoraEgresoAdm_KeyPress(KeyAscii As Integer)
   If Not mo_Teclado.CodigoAsciiEsEspecial(KeyAscii) Then
       If Not mo_Teclado.CodigoAsciiEsParaHora(KeyAscii) Then
           KeyAscii = 0
       End If
   End If
End Sub


Private Sub txtIdEstablecimientoDestino_KeyDown(KeyCode As Integer, Shift As Integer)
    mo_Teclado.RealizarNavegacion KeyCode, txtIdEstablecimientoDestino
    If KeyCode = vbKeyF1 Then
        btnBuscarEstablecimientoDestino_Click
    End If
    AdministrarKeyPreview KeyCode
End Sub


Private Sub txtIdEstablecimientoDestino_LostFocus()
    CompletarDatosDelEstablecimientoEnElLostFocus txtIdEstablecimientoDestino, lblNombreDestinoReferencia, Val(mo_cmbIdTipoReferenciaDestino.BoundText)
    mo_Formulario.MarcarComoVacio txtIdEstablecimientoDestino
End Sub

Private Sub txtIdEstablecimientoDestino_KeyPress(KeyAscii As Integer)
   If Not mo_Teclado.CodigoAsciiEsEspecial(KeyAscii) Then
       If Not mo_Teclado.CodigoAsciiEsNumero(KeyAscii) Then
           KeyAscii = 0
       End If
   End If
End Sub

Private Sub txtIdMedicoEgreso_KeyDown(KeyCode As Integer, Shift As Integer)
    mo_Teclado.RealizarNavegacion KeyCode, txtIdMedicoEgreso
    If KeyCode = vbKeyF1 Then
        btnBuscarMedicosEgreso_Click
    End If
    AdministrarKeyPreview KeyCode
End Sub

Private Sub txtIdMedicoEgreso_LostFocus()
    CompletarDatosDeMedicoEnElLostFocus txtIdMedicoEgreso, lblNombreMedicoEgreso
    mo_Formulario.MarcarComoVacio txtIdMedicoEgreso
End Sub

Private Sub txtIdMedicoEgreso_KeyPress(KeyAscii As Integer)
   If Not mo_Teclado.CodigoAsciiEsEspecial(KeyAscii) Then
       If Not mo_Teclado.CodigoAsciiEsNumero(KeyAscii) Then
           KeyAscii = 0
       End If
   End If
End Sub
Private Sub txtIdMedicoNacimiento_KeyDown(KeyCode As Integer, Shift As Integer)
    mo_Teclado.RealizarNavegacion KeyCode, txtIdMedicoNacimiento
    If KeyCode = vbKeyF1 Then
        btnMedicoRespNacimiento_Click
    End If
    AdministrarKeyPreview KeyCode
End Sub

Private Sub txtIdMedicoNacimiento_LostFocus()
    CompletarDatosDeMedicoEnElLostFocus txtIdMedicoNacimiento, lblNombreMedicoEgreso
    mo_Formulario.MarcarComoVacio txtIdMedicoNacimiento
End Sub

Private Sub txtIdMedicoNacimiento_KeyPress(KeyAscii As Integer)
   If Not mo_Teclado.CodigoAsciiEsEspecial(KeyAscii) Then
       If Not mo_Teclado.CodigoAsciiEsNumero(KeyAscii) Then
           KeyAscii = 0
       End If
   End If
End Sub

Private Sub txtIdServicioEgreso_KeyDown(KeyCode As Integer, Shift As Integer)
    mo_Teclado.RealizarNavegacion KeyCode, txtIdServicioEgreso
    AdministrarKeyPreview KeyCode
End Sub


Private Sub txtIdServicioEgreso_LostFocus()
    CompletarDatosDeServicioEnElLostFocus txtIdServicioEgreso, lblNombreServicioEgreso
    mo_Formulario.MarcarComoVacio txtIdServicioEgreso
End Sub

Private Sub txtIdServicioEgreso_KeyPress(KeyAscii As Integer)
   If Not mo_Teclado.CodigoAsciiEsEspecial(KeyAscii) Then
       If Not mo_Teclado.CodigoAsciiEsLetraONumero(KeyAscii) Then
           KeyAscii = 0
       End If
   End If
End Sub

Sub CargarDatosAlFormulario()
    Dim lnIdCamaSeleccionada As Long
    mo_Formulario.HabilitarDeshabilitar Me.lblNombreMedicoEgreso, True
    mo_Formulario.HabilitarDeshabilitar txtIdMedicoEgreso, False
    mo_Formulario.HabilitarDeshabilitar Me.txtIdServicioEgreso, False
    mo_Formulario.HabilitarDeshabilitar Me.lblNombreServicioEgreso, False
    mo_Formulario.HabilitarDeshabilitar Me.lblNombreMedicoNacimiento, False
    mo_Formulario.HabilitarDeshabilitar Me.txtNroCamaEgreso, False
    mo_Formulario.HabilitarDeshabilitar Me.txtIdEstablecimientoDestino, False
    mo_Formulario.HabilitarDeshabilitar lblNombreDestinoReferencia, False   'debb-05/04/2011
    
    
    If ml_TipoServicio <> sghHospitalizacion Then Me.cmdBuscaCamaEgreso.Visible = False
    
    Me.ucTransferenciasDetalle1.TipoServicio = ml_TipoServicio
    
    Me.ucDiagnosticosEgreso.TituloFrame = "Diagn�sticos de Egreso     (F1=Todos Dx)"
    Me.ucDiagnosticoNacimiento.TituloFrame = "Diagn�sticos de muerte fetal     (F1=Todos Dx)"
    Me.ucDiagnosticoComplicaciones.TituloFrame = "Complicaciones     (F1=Todos Dx)"
    Me.ucDiagnosticosMortalidad.TituloFrame = "Diagn�sticos de mortalidad     (F1=Todos Dx)"
    
    lcUltimoCodigoDeServicioTransferido = ""
        
    Select Case ml_TipoAccionAdmision
    Case sghAdmisionNormal  'Si el una admisi�n normal de hospitalizacion o de emergencia
        Select Case mi_Opcion
            Case sghModificar
                CargarDatosAlosControles
        End Select
        
    Case sghEnviarAObservacion
        mi_Opcion = sghAgregar
        ValoresPorDefecto
        CargarDatosParaEnviarAObservacion
        
    Case sghTrasladarAHospitalizacion
        mi_Opcion = sghAgregar
        ValoresPorDefecto
        CargarDatosParaEnviarAHospitalizacion
        
    Case sghDarDeAlta
        mi_Opcion = sghModificar
        CargarDatosAlosControles
        CargarDatosAdiconalesAltaMedica
        
    Case sghIngresarUnAlojamientoConjunto
        mi_Opcion = sghAgregar
        ValoresPorDefecto
        
        
    Case sghTransferencias
        mi_Opcion = sghModificar
        CargarDatosAlosControles
        
    End Select
    
     Select Case mi_Opcion
     Case sghModificar
     
     Case sghConsultar
    
    Case sghEliminar
    
    End Select
    
End Sub
Sub CargarDatosParaEnviarAObservacion()
        
        CargarDatosDeLasAtencionesPadres
        lcBuscaParametro.RetornaHoraServidorSQL1
        ml_ldFechaIngreso = lcBuscaParametro.RetornaFechaServidorSQL 'Format(Date, sighEntidades.DevuelveFechaSoloFormato_DMY)
        ml_lcHoraIngreso = lcBuscaParametro.RetornaHoraServidorSQLserverFormatoGalenhos 'Format(Now, sighEntidades.DevuelveHoraSoloFormato_HM)
        
End Sub
Sub CargarDatosParaEnviarAHospitalizacion()
        
        CargarDatosDeLasAtencionesPadres
        
        '1ro:   CARGAR DATOS DEL PACIENTE

        ml_ldFechaIngreso = lcBuscaParametro.RetornaFechaServidorSQL 'Format(Date, sighEntidades.DevuelveFechaSoloFormato_DMY)
        ml_lcHoraIngreso = lcBuscaParametro.RetornaHoraServidorSQLserverFormatoGalenhos 'Format(Now, sighEntidades.DevuelveHoraSoloFormato_HM)

End Sub
Sub DeshabilitarControlesParaEdicion()
    fraDatosReferenciaDestino.Enabled = False

End Sub

Sub ValoresPorDefecto()

    ml_ldFechaIngreso = lcBuscaParametro.RetornaFechaServidorSQL
    ml_lcHoraIngreso = lcBuscaParametro.RetornaHoraServidorSQLserverFormatoGalenhos
'    Me.ucNacimientoDetalle1.FechaIngreso = CDate(Format(ml_ldFechaIngreso, sighentidades.DevuelveFechaSoloFormato_DMY) & " " & ml_lcHoraIngreso)
    Me.ucNacimientoDetalle1.FechaIngreso = Format(ml_ldFechaIngreso, sighEntidades.DevuelveFechaSoloFormato_DMY)
    Me.ucNacimientoDetalle1.HoraIngreso = ml_lcHoraIngreso
End Sub
Sub Form_load()
    

    If mo_lbCargaTablasUnaVez = True Then
        lbCargaTablasUnaVez = False
        
        InicilizarParametros
        
        Me.ucDiagnosticosIngreso.inicializar
        Me.ucDiagnosticoComplicaciones.inicializar
        Me.ucDiagnosticoNacimiento.inicializar
        Me.ucDiagnosticosEgreso.inicializar
        Me.ucDiagnosticosMortalidad.inicializar
        Me.ucNacimientoDetalle1.inicializar
        Me.ucTransferenciasDetalle1.inicializar
        CargarComboBoxes
        GenerarRecordsetTemporal
        '
        lbBuscaDNIenReniec = IIf(wxParametro296 = "S", True, False)
        If lbBuscaDNIenReniec = True Then
           mo_Reniec.SeAccesaAlaWebDesdeGalenhos = True
           mo_Reniec.inicializar
        End If
    End If
    '
    SiempreCargaPorMovimiento
    validarboton
   If mo_cmbCondicionAlta.BoundText <> "" Then
     bntRevertirAlta.Visible = True
    Else
     bntRevertirAlta.Visible = False
    End If
End Sub

Sub SiempreCargaPorMovimiento()
    If mo_lbNuevoMovimiento = True Then
    
        mo_lbNuevoMovimiento = False
        lbPacienteNN = False
        lcCaptionTab2 = ""
        lnFocusCuandoCargeFrm = 0
        lnIdNacimientoSeleccionado = 0
        '
        Select Case ml_TipoServicio
        Case sghHospitalizacion
        Case sghEmergenciaConsultorios
        Case sghEmergenciaObservacion
        End Select
        '
        '
        btnAceptar.Enabled = True: btnAceptar.Visible = True
        '
        LimpiaTodosControles
        ConfiguraTABSsegunPermisosDelUsuario
        ConfigurarControles
        CargarDatosAlFormulario
        mo_Formulario.ConfigurarTipoLetra "Tahoma", "9", Me
        '
        
    End If
End Sub

Sub LimpiaTodosControles()
    If mi_Opcion = sghAgregar Then
            '
            '
            cmbIdDestinoAtencion.Text = ""
            txtIdServicioEgreso.Text = ""
            txtIdServicioEgreso.Tag = ""
            lblNombreServicioEgreso.Text = ""
            lblNombreMedicoEgreso.Text = ""
            txtIdMedicoEgreso.Text = ""
            cmbTipoAlta.Text = ""
            cmbCondicionAlta.Text = ""
            txtNroCamaEgreso.Text = ""
            txtFechaEgreso.Text = sighEntidades.FECHA_VACIA_DMY
            txtHoraEgreso.Text = sighEntidades.HORA_VACIA_HM
            txtFechaEgresoAdm.Text = sighEntidades.FECHA_VACIA_DMY
            txtHoraEgresoAdm.Text = sighEntidades.HORA_VACIA_HM
            cmbIdTipoReferenciaDestino.Text = ""
            txtIdEstablecimientoDestino.Text = ""
            lblNombreDestinoReferencia.Text = ""
            txtReferenciaD.Text = ""
            txtIdMedicoNacimiento.Text = ""
            lblNombreMedicoNacimiento.Text = ""
            chkSeRealizoNecropsia.Value = 0
            Me.txtIdMedicoEgreso.Tag = ""
            Me.txtIdMedicoNacimiento.Tag = ""
            Me.txtIdEstablecimientoDestino.Tag = ""
            Me.txtNroCamaEgreso.Tag = ""
            Me.txtIdServicioEgreso.Tag = ""
            '
            mo_cmbIdEspecialidadMedico.BoundText = ""
            mo_cmbIdServicio.BoundText = ""
            mo_cmbIdDestinoAtencion.BoundText = ""
            mo_cmbIdTipoReferenciaDestino.BoundText = ""
            mo_cmbCondicionAlta.BoundText = ""
            mo_cmbTipoAlta.BoundText = ""
            '
            lnIdDistritoSIS = 0: lnIdSexoSIS = 0: ldFechaNacimientoSIS = 0: lcSnombreSIS = "": lnIdPlanSIS = 0
            '
            ml_EstadoCuenta = 0
            ml_idCuentaAtencion = 0
            ml_IdAtencion = 0
            ml_IdAtencionPadre = 0
            mo_NroServiciosQuePasoElPaciente = 0
            ml_IdPaciente = 0
            ms_Autogenerado = ""
            ml_IdMedico = 0
            ms_NombreMedico = ""
            ml_IdPrestamo = 0
            lcApP = ""
            lcApM = ""
            lcPnom = ""
            lcSnombreReniec = "": ldFnacimientoReniec = 0: lnIdSexoReniec = 0: lcDireccionReniec = "": mb_UsoWebReniec = False
            ml_IdServicioConCamaDisponible = 0
            lbPacienteNN = False
            lnFocusCuandoCargeFrm = 0
            lnIdPlanAnterior = 0
            lnIdTipoFinanciamientoAnterior = 0
    End If
    lcUltimoCodigoDeServicioTransferido = ""
    txtNroCamaEgreso.Visible = True: lblNroCamaEgreso.Visible = True
    lblFechaEgresoAdm.Visible = True: txtFechaEgresoAdm.Visible = True: txtHoraEgresoAdm.Visible = True
    
    '
    Set mrs_Diagnosticos3 = Nothing
    Me.ucDiagnosticoComplicaciones.LimpiarDatos
    Me.ucDiagnosticoNacimiento.LimpiarDatos
    Me.ucDiagnosticosEgreso.LimpiarDatos
    Me.ucDiagnosticosMortalidad.LimpiarDatos
    Me.ucNacimientoDetalle1.LimpiarDatos
    '

    '
    Set mo_Diagnosticos = Nothing
    
End Sub
Sub ConfiguraTABSsegunPermisosDelUsuario()
    
    Dim oRsPermisosTabs As New Recordset
    Me.TabEgresos.TabsPerRow = 4
    Me.TabEgresos.TabVisible(0) = True
    Me.TabEgresos.TabVisible(1) = False
    Me.TabEgresos.TabVisible(2) = False
    Me.TabEgresos.TabVisible(3) = False
    Set oRsPermisosTabs = ms_ReglasSeguridad.UsuariosRolesSeleccionarPermisosTodos(ml_IdUsuario)
    If oRsPermisosTabs.RecordCount > 0 Then
       Do While Not oRsPermisosTabs.EOF
          Select Case oRsPermisosTabs.Fields!IdPermiso
          Case 350    'Admision Hosp/Emerg - Ver TAB 1.   Datos del Paciente
          Case 351    'Admisi�n Hosp/Emerg - Ver TAB 2.1 Ingreso
          Case 352    'Admisi�n Hosp/Emerg - Ver TAB 2.2 Transferencia
          Case 353    'Admisi�n Hosp/Emerg - Ver TAB 2.3 Causas Externas morbilidad Ing.
          Case 354    'Admisi�n Hosp/Emerg - Ver TAB 2.4 Diagn�sticos Ing.
          Case 355    'Admisi�n Hosp/Emerg - Ver TAB 3.1 Egreso
          Case 356    'Admisi�n Hosp/Emerg - Ver TAB 3.2 Dx y Complicaciones Egr
               Me.TabEgresos.TabVisible(1) = True
          Case 357    'Admisi�n Hosp/Emerg - Ver TAB 3.3 Nacimientos Egr
               Me.TabEgresos.TabVisible(2) = True
          Case 358    'Admisi�n Hosp/Emerg - Ver TAB 3.4 Mortalidad Egr
               Me.TabEgresos.TabVisible(3) = True
               
              
               
               
          Case 362    'Admisi�n Hosp - Confirmar llegada de Paciente desde Adm.Emerg
               lbUsuarioConfirmaLlegada = True
          Case 363    'Admisi�n Hosp - Confirmar llegada de Paciente Transferido
               lbUsuarioConfirmaTransferencia = True
          End Select
          oRsPermisosTabs.MoveNext
       Loop
    End If
    Set oRsPermisosTabs = Nothing
   ' If ml_TipoServicio <> sghHospitalizacion Then
   '    Me.TabEgresos.TabVisible(2) = False
   ' End If
End Sub
Sub ConfigurarControles()
Dim oDOCuentaAtencionPadre As New DOCuentaAtencion
Dim oConexion As New Connection
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
     
    Me.ucDiagnosticoComplicaciones.TituloFrame = "Complicaciones     (F1=Todos Dx)"
    Me.ucDiagnosticosEgreso.TituloFrame = "Diagn�sticos egreso     (F1=Todos Dx)"
    HabilitarFrameDestino False

    Select Case ml_TipoServicio
    Case sghHospitalizacion
        
        TituloDeForm "hospitalizaci�n"
    

    Case sghEmergenciaConsultorios
        
        TituloDeForm "emergencia"
        
        txtNroCamaEgreso.Visible = False: lblNroCamaEgreso.Visible = False
        lblFechaEgresoAdm.Visible = False: txtFechaEgresoAdm.Visible = False: txtHoraEgresoAdm.Visible = False
        

    
    Case sghEmergenciaObservacion
    
        'No se debe ver nacimientos
        TabEgresos.TabVisible(2) = False    'TabEgresos.TabVisible(1) = False
        TabEgresos.TabsPerRow = 3
        
        TituloDeForm "emergencia"

    End Select

    oConexion.Close
    Set oConexion = Nothing
End Sub
Sub TituloDeForm(sTitulo As String)
        
        Select Case mi_Opcion
        Case sghAgregar
            Me.Caption = "Agrega admisi�n " & sTitulo
        Case sghModificar
            Me.Caption = "Alta M�dica " & sTitulo
        Case sghConsultar
            Me.Caption = "Consulta admisi�n " & sTitulo
        Case sghEliminar
            Me.Caption = "Elimina admisi�n " & sTitulo
        End Select

End Sub
'------------------------------------------------------------------------------------
'   CargarDatosAlFormulario
'   Descripci�n:    Seleccionar un registro unico de la tabla CuentasAtencion
'   Par�metros:     Ninguno
'------------------------------------------------------------------------------------

Sub Form_Activate()
  
   
   SiempreCargaPorMovimiento
   If mi_Opcion <> sghAgregar Then
        If Not mb_ExistenDatos Then
           Me.Visible = False
           LimpiarVariablesDeMemoria
        End If
        On Error Resume Next
        Select Case lnFocusCuandoCargeFrm
        Case 0  'No se ha realizado ninguna transferencia
        Case 1   'Confirmacion de Transferencias
        Case 2   'confirmacion de llegada al Servicio
        Case 3   'al  menos se realiz� una transferencia
             lcCaptionTab2 = TabEgresos.Caption
             If TabEgresos.Tab = 0 Then
                cmbIdDestinoAtencion.SetFocus
             End If
        End Select
        lnFocusCuandoCargeFrm = 100
   Else
        If ml_TipoServicio = sghEmergenciaConsultorios Then
        End If
   End If
   txtIdDiagnostico.Text = ""
   txtIdDiagnostico.Tag = ""
   
   LimpiarDatos1
   validarboton
   CargarDatosAdiconalesAltaMedica
   cargargrillasDiagMortalidad
   validarboton1
   ValidarTopico2
   
   
    If mo_cmbCondicionAlta.BoundText <> "" Then
     bntRevertirAlta.Visible = True
    Else
     bntRevertirAlta.Visible = False
    End If
    Set oRsConcurrencia = Nothing
End Sub
Sub validarboton1()
Select Case ml_TipoServicio
 Case sghEmergenciaConsultorios
        If Val(mo_cmbCondicionAlta.BoundText) = 2 And Val(mo_cmbTipoAlta.BoundText) = 6 Then
            Me.btnPapeleta.Visible = True
        End If
End Select
End Sub
Sub AdministrarKeyPreview(KeyCode As Integer)
    
    Select Case KeyCode
    'Case vbKeyEscape
    '    btnCancelar_Click
    Case vbKeyF2
        btnAceptar_Click
    End Select
       
End Sub

Private Sub btnAceptar_Click()
  If btnAceptar.Enabled = False Then
      Exit Sub
   End If
   Dim oConexion As New Connection
   oConexion.Open sighEntidades.CadenaConexion
   oConexion.CursorLocation = adUseClient
   Select Case mi_Opcion
   Case sghModificar
       'grabarDiagMortalidad
       If ValidarDatosObligatorios() Then
            CargaDatosAlObjetosDeDatos
            
           If ValidarReglas() Then
               If Not ValidarDiasInternamiento() Then Exit Sub
               If ModificarDatos() Then
                   MsgBox " Los datos se modificaron correctamente, para la Cuenta N� " & Trim(Str(ml_idCuentaAtencion)), vbInformation, Me.Caption
                   'ValidarReportes
                   ValidarTopico
                  
                   If mo_Atenciones.IdFormaPago = 2 And Me.txtFechaEgreso.Text <> sighEntidades.FECHA_VACIA_DMY Then
                        'mgaray201410e
                        
                        If ServicioImprimeFUAAdmision(mo_Atenciones.IdServicioIngreso) = False Then
                            If ServicioUsaFua(mo_Atenciones.IdServicioEgreso) = True Then
                                btnImprimeFichaSIS_Click
                            End If
                        End If
                   End If
                   Me.Visible = False
                   LimpiarVariablesDeMemoria
                   Me.ucDiagnosticosIngreso.LimpiarDatos1
               Else
                   MsgBox "No se pudo modificar los datos" + Chr(13) + ms_MensajeError, vbExclamation, Me.Caption
               End If
           End If
       End If
   End Select
   oConexion.Close
   Set oConexion = Nothing

End Sub
Private Sub cargargrillasDiagMortalidad()
    Dim rsDiagMortalidad As New ADODB.Recordset
'    If txtIdDiagnostico.Text <> "" Then
    Set rsDiagMortalidad = mo_AdminAdmision.CargarDiagMortalidad(Me.idCuentaAtencion)
    LimpiarDatos
    Do While Not rsDiagMortalidad.EOF
        With mrs_Diagnosticos
            .AddNew
            .Fields!IdAtencionDiagnostico = rsDiagMortalidad!IdAtencionDiagnostico
            .Fields!IdDiagnostico = rsDiagMortalidad!IdDiagnostico
            .Fields!CodigoCIE10 = rsDiagMortalidad!CodigoCIE10
            .Fields!Descripcion = rsDiagMortalidad!Descripcion
            .Fields!idTipoDiagnostico = rsDiagMortalidad!IdSubclasificacionDx
            .Fields!TipoDx = rsDiagMortalidad!TipoDx
        End With
                rsDiagMortalidad.MoveNext
    Loop
    mo_Apariencia.ConfigurarFilasBiColores grdDiagnosticosMortalidad, sighEntidades.GrillaConFilasBicolor
'    End If
End Sub
Function ValidarDiasInternamiento() As Boolean
    ValidarDiasInternamiento = False
    ValidarDiasInternamiento = True
End Function

'J. NICOLAS 09032017
Private Sub ValidarTopico()
Dim Topico As New SIGHReportes.clHistoriaClinicaHosp
    Set rsTopico = Topico.ValidarTopico(Val(Me.txtIdServicioEgreso.Tag))
        With rsTopico
            On Error Resume Next
            
            If rsTopico.RecordCount <> 0 Then
            
                If rsTopico!IdServicio = Val(Me.txtIdServicioEgreso.Tag) Then
                    
                    mo_Formulario.HabilitarDeshabilitar Me.btnPapeleta, True
                    Select Case ml_TipoServicio
                    Case sghHospitalizacion
                        If Val(mo_cmbIdDestinoAtencion.BoundText) = 30 And Val(mo_cmbTipoAlta.BoundText) = 2 Then
                          RetiroVoluntario
                        End If
                    Case sghEmergenciaConsultorios
    
                        If Val(mo_cmbIdDestinoAtencion.BoundText) = 20 And Val(mo_cmbTipoAlta.BoundText) = 2 Then
                          RetiroVoluntario
                          Me.btnPapeleta.Visible = True
                        
                        End If
  
                     End Select
                      mo_Formulario.HabilitarDeshabilitar Me.btnEpicrisis, True
                     
                    Exit Sub
                End If
                
            Else
              If rsTopico.RecordCount = 0 And ml_TipoServicio = sghEmergenciaConsultorios Then
                'mo_Formulario.HabilitarDeshabilitar txtenfermedadactual, True
                ValidarReportes
                mo_Formulario.HabilitarDeshabilitar Me.btnPapeleta, True
              Else
                ValidarReportes
                mo_Formulario.HabilitarDeshabilitar Me.btnPapeleta, True
                
              End If
            End If
            
    End With
End Sub
'J. NICOLAS 09032017

Private Sub ValidarTopico2()
Dim Topico As New SIGHReportes.clHistoriaClinicaHosp

  'If ml_TipoServicio = sghHospitalizacion Then
    Set rsTopico = Topico.ValidarTopico(Val(Me.txtIdServicioEgreso.Tag))
        With rsTopico
            On Error Resume Next
            If rsTopico.RecordCount <> 0 Then
                If rsTopico!IdServicio = Val(Me.txtIdServicioEgreso.Tag) Then
 
                mo_Formulario.HabilitarDeshabilitar txtratamiento, False
                mo_Formulario.HabilitarDeshabilitar txtpronostico, False
                mo_Formulario.HabilitarDeshabilitar txtEnfermedadActual, False
                Me.btnPapeleta.Visible = True
                Me.btnEpicrisis.Visible = False
                End If
            Else
                If ml_TipoServicio = sghEmergenciaConsultorios Then
                 mo_Formulario.HabilitarDeshabilitar txtEnfermedadActual, True
                Else
                 mo_Formulario.HabilitarDeshabilitar txtEnfermedadActual, True
                End If
                Me.btnPapeleta.Visible = True
                Me.btnEpicrisis.Visible = True
                mo_Formulario.HabilitarDeshabilitar txtratamiento, True
                mo_Formulario.HabilitarDeshabilitar txtpronostico, True
                
                
                'Exit Sub
            End If
            
    End With
   
   
   
  
End Sub
Private Sub ValidarReportes()
 Select Case ml_TipoServicio
    Case sghHospitalizacion
        If Val(mo_cmbIdDestinoAtencion.BoundText) = 30 And Val(mo_cmbTipoAlta.BoundText) = 2 Then
   
            RetiroVoluntario
            mo_Formulario.HabilitarDeshabilitar Me.btnEpicrisis, True
        Else
            PapeletaAlta
            ImpresionAlta
             mo_Formulario.HabilitarDeshabilitar Me.btnEpicrisis, True
        End If
    Case sghEmergenciaConsultorios
    
        If Val(mo_cmbIdDestinoAtencion.BoundText) = 20 And Val(mo_cmbTipoAlta.BoundText) = 2 Then
                RetiroVoluntario
                Me.btnPapeleta.Visible = True
            ElseIf Val(mo_cmbIdDestinoAtencion.BoundText) = 21 And Val(mo_cmbTipoAlta.BoundText) = 6 Then
                ImpresionAlta
                Me.btnPapeleta.Visible = True
            Else
                ImpresionAlta
                Me.btnPapeleta.Visible = True
        End If
     Case sghEmergenciaObservacion
    
        If Val(mo_cmbIdDestinoAtencion.BoundText) = 46 And Val(mo_cmbTipoAlta.BoundText) = 2 Then
                RetiroVoluntario
                Me.btnPapeleta.Visible = True
            ElseIf Val(mo_cmbIdDestinoAtencion.BoundText) = 41 And Val(mo_cmbTipoAlta.BoundText) = 6 Then
                Me.btnPapeleta.Visible = True
            Else
                ImpresionAlta
                Me.btnPapeleta.Visible = True
        End If
 End Select

End Sub
Private Sub RetiroVoluntario()
    Select Case ml_TipoServicio
        Case sghHospitalizacion
        Dim oRptHistoriaClinicaHosp As New SIGHReportes.clHistoriaClinicaHosp
        oRptHistoriaClinicaHosp.IdAtencion = Me.IdAtencion
        oRptHistoriaClinicaHosp.CrearReportesRetiroVoluntario (Me.IdAtencion)
        Set oRptHistoriaClinicaHosp = Nothing
        Me.Visible = False
        
        Case sghEmergenciaConsultorios
        Dim oRptHistoriaClinicaHosp1 As New SIGHReportes.clHistoriaClinicaHosp
        oRptHistoriaClinicaHosp1.IdAtencion = Me.IdAtencion
        oRptHistoriaClinicaHosp1.CrearReportesRetiroVoluntario (Me.IdAtencion)
        Set oRptHistoriaClinicaHosp1 = Nothing
        Me.Visible = False

        Case sghEmergenciaObservacion
        Dim oRptHistoriaClinicaHosp2 As New SIGHReportes.clHistoriaClinicaHosp
        oRptHistoriaClinicaHosp2.IdAtencion = Me.IdAtencion
        oRptHistoriaClinicaHosp2.CrearReportesRetiroVoluntario (Me.IdAtencion)
        Set oRptHistoriaClinicaHosp2 = Nothing
        Me.Visible = False
    End Select
End Sub
Private Sub btnCancelar_Click()
   Me.Visible = False
   LimpiarVariablesDeMemoria
End Sub

Function ValidarDatosObligatorios() As Boolean
  Dim smensaje As String
   smensaje = ""
   ValidarDatosObligatorios = False
   
   '-------------------------------------------------------------------------
   '                VALIDA DATOS DE LA CUENTA DE ATENCION
   '-------------------------------------------------------------------------
   
    '---------------------------------------------------------------------------------
    '           VALIDA DATOS DE LA ATENCION
    '---------------------------------------------------------------------------------
   '
   CambioFechaNacimiento Format(mo_Pacientes.FechaNacimiento, sighEntidades.DevuelveFechaSoloFormato_DMY), _
                         Format(mo_Pacientes.FechaNacimiento, sighEntidades.DevuelveHoraSoloFormato_HM)
                         
       If cmbIdDestinoAtencion.Text = "" Then
            smensaje = smensaje + "Ingrese el Destino de la Atenci�n" + Chr(13)
        ElseIf txtIdMedicoEgreso = "" Then
            smensaje = smensaje + "Ingrese el Medico de Egreso" + Chr(13)
       ElseIf Me.ucDiagnosticosEgreso.rsDiagnosticos.RecordCount = 0 Then
            smensaje = smensaje + "Ingrese el Diagn�stico de Egreso" + Chr(13)
       End If
   
   '
   '---------------------------------------------------------------------------------
   '           VALIDA DATOS DE PACIENTES
   '---------------------------------------------------------------------------------
   '
   If smensaje <> "" Then
       MsgBox smensaje, vbInformation, Me.Caption
       Exit Function
   End If
   
   ValidarDatosObligatorios = True
End Function
Private Function grabarDiagMortalidad() As Boolean
Dim odoDiagMortalidad As New DOAtencionDiagnostico
Dim odatos As New ReglasAdmision

    If mrs_Diagnosticos.RecordCount > 0 Then
            mrs_Diagnosticos.MoveFirst
            Do While Not mrs_Diagnosticos.EOF

              If IsNull(mrs_Diagnosticos.Fields!IdAtencionDiagnostico) Or mrs_Diagnosticos.Fields!IdAtencionDiagnostico = 0 Then
                    odoDiagMortalidad.IdAtencion = CLng(ml_IdAtencion)
                    odoDiagMortalidad.IdClasificacionDx = 4
                    odoDiagMortalidad.IdDiagnostico = mrs_Diagnosticos.Fields!IdDiagnostico
                    odoDiagMortalidad.IdSubclasificacionDx = mrs_Diagnosticos.Fields!idTipoDiagnostico
              
                    grabarDiagMortalidad = odatos.DiagnosticosMortalidad(odoDiagMortalidad)
                    
                    grabarDiagMortalidad = True
              Else
           
              End If
                mrs_Diagnosticos.MoveNext
            Loop
        Else
            grabarDiagMortalidad = True
        End If
End Function
Function ValidarReglas() As Boolean
    Dim lcMensaje As String
    Dim rsCitas As New Recordset
    ValidarReglas = False
    
   
    
    Dim lIdCausaBasica As Long
    Dim lIdCausaIntermedia As Long
    Dim lIdCausaFinal As Long
    Dim lIdDxPrincipal As Long
    Dim lIdDxIngreso As Long
    
    ObtenerDiagnosticos lIdDxPrincipal, lIdCausaBasica, lIdCausaIntermedia, lIdCausaFinal, lIdDxIngreso
      
        If Me.txtFechaEgreso <> sighEntidades.FECHA_VACIA_DMY Then
         If txtIdMedicoEgreso.Text = "" Then
            MsgBox "Por favor debe registrar el M�dico del Alta", vbExclamation, Me.Caption
            Exit Function
            End If
'         If mo_cmbCondicionAlta.BoundText = "4" And txtNroActaDef.Text = "" Then
'               MsgBox "Por favor ingresar el Nro Acta de Defuncion", vbInformation, Me.Caption
'               Me.txtNroActaDef.SetFocus
'               Exit Function
'         End If

         If ml_TipoServicio <> sghHospitalizacion Then
            If lIdDxIngreso = 0 Then   'debb-05/04/2011
               MsgBox "Por favor asigne el Diagn�stico de INGRESO", vbInformation, Me.Caption
               Exit Function
            End If
         
            If DateDiff("h", Format(ml_ldFechaIngreso, sighEntidades.DevuelveFechaSoloFormato_DMY) & " " & ml_lcHoraIngreso, Me.txtFechaEgreso & " " & Me.txtHoraEgreso.Text) > Val(wxParametro324) Then
                MsgBox "En Emergencia, la FECHA DE EGRESO no  puede pasar de " & wxParametro324 & " horas", vbExclamation, Me.Caption
                Exit Function
            End If
         Else
            'nacimientos en Hospitalizacion
'            Dim oDOAtencionNacimiento As New DOAtencionNacimiento
'            Dim oDOAtencionDiagnostico As New DOAtencionDiagnostico
'            Dim lbContinuar As Boolean
'            If mo_Nacimientos.Count > 0 Then
'                lbContinuar = True
'                '
''                If mo_Pacientes.IdDocIdentidad <> 1 Then
''                   lbContinuar = False
''                ElseIf Len(mo_Pacientes.NroDocumento) <> 8 Then
''                   lbContinuar = False
''                End If
''                If lbContinuar = False Then
''                    MsgBox "(Ficha 1) debe ingresar el DNI de la madre (8 digitos) ", vbExclamation, Me.Caption
''                    Exit Function
''                End If
'                '
'                'J NICOLAS REVISAR
''                If lbContinuar = True Then
''                    For Each oDOAtencionNacimiento In mo_Nacimientos
''                        If oDOAtencionNacimiento.idCondicionRN = 2 Then
''                            lbContinuar = False
''                            If Not mo_Diagnosticos Is Nothing Then
''                                For Each oDOAtencionDiagnostico In mo_Diagnosticos
''                                    If oDOAtencionDiagnostico.IdClasificacionDx = sghHospitalizacionNacimiento Then
''                                       lbContinuar = True
''                                       Exit For
''                                    End If
''                                 Next
''                            End If
''                            If lbContinuar = False Then
''                                MsgBox "Ficha (3.3) Nacimientos -> Hubo un nacido MUERTO, deber� ingresar un 'Dx de Muerte Fetal'", vbExclamation, Me.Caption
''                                Exit Function
''                            Else
''                                Exit For
''                            End If
''                        End If
''                     Next
''                 End If
'            End If
'            Set oDOAtencionNacimiento = Nothing
'            Set oDOAtencionDiagnostico = Nothing
         End If
'
         If CDate(Me.txtFechaEgreso.Text & " " & Me.txtHoraEgreso.Text) < CDate(Format(ml_ldFechaIngreso, sighEntidades.DevuelveFechaSoloFormato_DMY) & " " & ml_lcHoraIngreso) Then
             MsgBox "La fecha de EGRESO MEDICO no puede ser menor que la fecha de INGRESO", vbExclamation, Me.Caption
             Exit Function
         End If
        
        'PJLLE 12062017
        
        If CDate(Me.txtFechaEgreso.Text) > ldFechaActualServidor Then
            MsgBox "La FECHA DE EGRESO, no puede ser mayor a HOY", vbInformation, Me.Caption
            Exit Function
        End If
        
        '23062017
         
         Set rsValidarFechaAlta = mo_AdminAdmision.ValidarFechaAlta(ml_idCuentaAtencion)
         If CDate(Me.txtFechaEgreso.Text & " " & Me.txtHoraEgreso.Text) < CDate(rsValidarFechaAlta!FechaOcupacion & " " & rsValidarFechaAlta!HoraOcupacion) Then
             MsgBox "La fecha de EGRESO MEDICO no puede ser menor que la ultima fecha de TRANSFERENCIA", vbExclamation, Me.Caption
             Exit Function
         End If
         
         
         If DateDiff("d", Format(ml_ldFechaIngreso, sighEntidades.DevuelveFechaSoloFormato_DMY), Me.txtFechaEgreso) > Val(sighEntidades.EstanciaMaxHospitalizacion) Then
             If MsgBox("�El intervalo entre la fecha de ingreso y egreso es de mayor que la estancia m�xima (" & _
                         sighEntidades.EstanciaMaxHospitalizacion + " d�as) �" & Chr(13) & "Fecha de Ingreso: " & _
                         ml_ldFechaIngreso & " -  Fecha de Egreso: " & Me.txtFechaEgreso & Chr(13) & _
                         "�Es correcto?", vbYesNo + vbQuestion, Me.Caption) = vbNo Then
                Exit Function
            End If
         End If
    
         If Me.txtFechaEgresoAdm <> sighEntidades.FECHA_VACIA_DMY Then
            If CDate(Me.txtFechaEgresoAdm) < CDate(Me.txtFechaEgresoAdm) Then
                MsgBox "La fecha de egreso administrativo no puede ser menor que la fecha de egreso m�dico", vbExclamation, Me.Caption
                Exit Function
            End If
         End If
        
'         If Val(mo_cmbCondicionAlta.BoundText) = 4 Then   'Paciente Fallecido
'           If ucDiagnosticosMortalidad.rsDiagnosticos.RecordCount = 0 Then
''            If lIdCausaFinal = 0 Then
'                MsgBox "La condici�n del paciente indica PACIENTE FALLECIDO, Por favor ingreso de DIAGNOSTICO -> CAUSA FINAL (ficha 3.4)", vbInformation, Me.Caption
'                Me.TabEgresos.Tab = 3
''                ucDiagnosticosEgreso.LimpiarDatos
'                Exit Function
'            End If
'            If lIdCausaBasica = 0 Then
'                If lIdCausaIntermedia <> 0 Then
'                    MsgBox "Por favor antes de llenar la causa intermedia debe llenar la causa b�sica", vbInformation, Me.Caption
'                    Exit Function
'                End If
'            End If
'         Else
'           If lblNombreMedicoEgreso.Text <> "" Then
'              If lIdDxPrincipal = 0 Then
'                  MsgBox "Por favor debe llenar DIAGNOSTICO -> PRINCIPAL", vbInformation, Me.Caption
'                  Exit Function
'              End If
'              If cmbCondicionAlta.Text = "" Then
'                 MsgBox "Por favor debe elegir la CONDICION DE ALTA", vbInformation, Me.Caption
'                 Exit Function
'              End If
'           End If
'         End If
'         '

       If Val(mo_cmbCondicionAlta.BoundText) = 4 Then   'Paciente Fallecido
    
'    ucDiagnosticosMortalidad.rsDiagnosticos.RecordCount = 0
           If mrs_Diagnosticos.RecordCount = 0 Then
'            If lIdCausaFinal = 0 Then
                MsgBox "La condici�n del paciente indica PACIENTE FALLECIDO, Por favor ingreso de DIAGNOSTICO -> CAUSA FINAL (ficha 3.4)", vbInformation, Me.Caption
                Me.TabEgresos.Tab = 3
'                ucDiagnosticosEgreso.LimpiarDatos
                Exit Function
            End If
'            If lIdCausaBasica = 0 Then
'                If lIdCausaIntermedia <> 0 Then
'                    MsgBox "Por favor antes de llenar la causa intermedia debe llenar la causa b�sica", vbInformation, Me.Caption
'                    Exit Function
'                End If
'            End If
         Else
           If lblNombreMedicoEgreso.Text <> "" Then
              If lIdDxPrincipal = 0 Then
                  MsgBox "Por favor debe llenar DIAGNOSTICO -> PRINCIPAL", vbInformation, Me.Caption
                  Exit Function
              End If
              If cmbCondicionAlta.Text = "" Then
                 MsgBox "Por favor debe elegir la CONDICION DE ALTA", vbInformation, Me.Caption
                 Exit Function
              End If
           End If
         End If
         '
         
         
    If mo_ReglasSISgalenhos.SisFUAyaFueEnviadoAlSisLIMA(ml_idCuentaAtencion, ml_IdFuenteFinanciamiento, wxParametro302) = True Then
            Exit Function
         End If
         If mo_Pacientes.idTipoSexo = 2 And DestinoAntecionChequeaEnPartos = True Then
            If mo_AdminAdmision.ChequeaSiTuboDxParto(mo_Diagnosticos) = True Then
               If mo_Nacimientos.Count = 0 Then
                    MsgBox "La paciente tubo Dx de PARTO, por favor debe registrar cada Nacimiento (Ficha 3.3)" & _
                            Chr(13) & Chr(13) & "(seg�n DESTINO ATENCION)", vbInformation, Me.Caption
                    On Error Resume Next
                    TabEgresos.Tab = 2
                    Exit Function
               End If
            End If
         End If
    End If
    '
    
    'Verifica si algunos de los servicios es de cirugia, ginecologia u obstetricia
    Dim bServPerteneceACirugiaOGinecologia As Boolean
    Dim bServicioPerteneceAPediatria As Boolean
    bServPerteneceACirugiaOGinecologia = False
    bServicioPerteneceAPediatria = False
    Dim oDOOcupacion As New DOEstanciaHospitalaria
    Dim oDOServicio As New doServicio
    Dim lIdDepartamento As Long
    
    
    For Each oDOOcupacion In mo_OcupacionCamas
        lIdDepartamento = mo_AdminSErviciosHosp.ServiciosSeleccionarIdDepartamento(oDOOcupacion.IdServicio)
        If lIdDepartamento = 3 Or lIdDepartamento = 4 Then  'Cirugia y (Ginecologia y Obstetricia)
            bServPerteneceACirugiaOGinecologia = True
        End If
        If lIdDepartamento = 2 Then  'Pediatria
            bServicioPerteneceAPediatria = True
        End If
        
    Next
    If mi_Opcion = sghModificar Then
        If mo_NroServiciosQuePasoElPaciente < mo_OcupacionCamas.Count And lcUltimoCodigoDeServicioTransferido = Me.txtIdServicioEgreso.Text Then
           MsgBox "No puede transferir al mismo SERVICIO", vbInformation, Me.Caption
           Exit Function
        End If
    End If
    
    'Si tiene algun servicio del dpto de cirugia , ginecologia y obstetricia
    If bServPerteneceACirugiaOGinecologia Then
        If mo_Procedimientos.Count = 0 Then
            

        End If
    End If
    
    'Valida la infeccion intrahospitalaria
    If Not HuboDiagnosticoInfeccionAlIngreso() Then
        If HayDiagnosticosInfeccionAlEgreso() Then
            If MsgBox("Los diagnosticos muestran la existencia de infecci�n intrahospitalaria, �Es correcto?", vbQuestion + vbYesNo, Me.Caption) = vbNo Then
                mo_DoAtencionDatosAdicionales.HuboInfeccionIntraHospitalaria = False
            Else
                mo_DoAtencionDatosAdicionales.HuboInfeccionIntraHospitalaria = True
            End If
        End If
    End If
    
    'referencia EGRESO
    If cmbIdDestinoAtencion.Text <> "" Then
         Dim sCodigoDestino As String
        sCodigoDestino = Trim(Split(cmbIdDestinoAtencion.Text, " = ")(0))
        If sCodigoDestino = "R" Or sCodigoDestino = "C" Then
           If lblNombreDestinoReferencia.Text = "" Then
              MsgBox "Debe elejir el ESTABLEC.REFERIDO (Destino)(ficha 3.1)", vbInformation, Me.Caption
              Me.TabEgresos.Tab = 0
              Exit Function
           End If
           If txtReferenciaD.Text = "" Then
              MsgBox "Debe registrar el N�REFERENCIA (Destino)(ficha 3.1)", vbInformation, Me.Caption
              Me.TabEgresos.Tab = 0
              Exit Function
           End If
        End If
    End If
    
    
    If mi_Opcion = sghAgregar And wxParametro302 = "S" And ml_IdFuenteFinanciamiento = sghFuenteFinanciamiento.sghFFSIS Then
       lcMensaje = mo_ReglasSISgalenhos.ChequeaCodigoEstablecimientoAdscripcion(lcCodigoEstablecimientoAdscripcionSIS, _
                                           ml_TipoServicio, _
                                           mo_AdminAdmision.TiposOrigenAtencionDevuelveIdSis(ml_IdViasAdmision), _
                                           "")
       If lcMensaje <> "" Then
             MsgBox lcMensaje, vbInformation, Me.Caption
             
             CargarAutomaticamenteEstablecimientoDestinoSIS ' Frank 2608
            
             Exit Function
       End If
    End If
    If mi_Opcion = sghModificar And Me.txtFechaEgreso.Text <> sighEntidades.FECHA_VACIA_DMY Then
'       If Me.UcEpisodioClinico1.ValidaReglas(" (Ficha 3.1)") = False Then
'          Me.TabEgresos.Tab = 0
'          Exit Function
'       End If
    End If
    If wxParametro302 = "S" And ml_IdFuenteFinanciamiento = sghFuenteFinanciamiento.sghFFSIS And _
                                                                                         mi_Opcion = sghEliminar Then
            Set rsCitas = mo_ReglasSISgalenhos.SisFuaAtencionSeleccionarPorCuenta(ml_idCuentaAtencion)
            If rsCitas.RecordCount > 0 Then
               MsgBox "El formato FUA ya fu� generado: " & rsCitas.Fields!fuaDisa & "-" & rsCitas!fuaLote & "-" & _
                      rsCitas!FuaNumero & Chr(13) & "Debe eliminar el formato FUA (m�dulo: SIS, opci�n: Formato FUA)", _
                      vbInformation, Me.Caption
               Exit Function
            End If
    End If
    Set oDOOcupacion = Nothing
    Set oDOServicio = Nothing
    Set rsCitas = Nothing
    ValidarReglas = True

End Function
Public Sub CargarAutomaticamenteEstablecimientoDestinoSIS() 'Frank 2808
                If lcBuscaParametro.SeleccionaFilaParametro(326) = "S" And lcCodigoEstablecimientoAdscripcionSIS <> "" Then
                   Dim lcCodigoSis As String
                   Dim lcEstablecimientoOrigen As String
                   Dim DOEstablecimiento As New DOEstablecimiento
                   Dim oRsEstabNoMINSA As Recordset
                   Dim lnIdOrigenDelPacienteDesdeFUA As Long
                   lnIdOrigenDelPacienteDesdeFUA = mo_AdminAdmision.TiposOrigenAtencionDevuelveIdSis(ml_IdViasAdmision)
                   
                   If Val(lcBuscaParametro.SeleccionaFilaParametro(280)) <> Val(lcCodigoEstablecimientoAdscripcionSIS) Then
                      If lcBuscaParametro.SeleccionaFilaParametro(282) <> "S" Then 'Hospital
                           If Not (lnIdOrigenDelPacienteDesdeFUA = "4" Or lnIdOrigenDelPacienteDesdeFUA = "6") Then 'Referido CE, ContraReferido
'                                ml_IdViasAdmision = 12
                                If mo_AdminServiciosComunes.EstablecimientosSeleccionarPorCodigo(Right(lcCodigoEstablecimientoAdscripcionSIS, 5), DOEstablecimiento) = True Then
                                    mo_cmbIdTipoReferenciaDestino.BoundText = 1 'MINSA
                                    txtIdEstablecimientoDestino.Text = DOEstablecimiento.Codigo
                                    txtIdEstablecimientoDestino.Tag = DOEstablecimiento.IdEstablecimiento
                                    lblNombreDestinoReferencia.Text = DOEstablecimiento.nombre
                                Else
                                    Set oRsEstabNoMINSA = mo_AdminServiciosComunes.EstablecimientosNoMinsaSeleccionarPorCodigo(Right(lcCodigoEstablecimientoAdscripcionSIS, 5))
                                    If oRsEstabNoMINSA.RecordCount > 0 Then
                                        oRsEstabNoMINSA.MoveFirst
                                        mo_cmbIdTipoReferenciaDestino.BoundText = 2 'NO MINSA
                                        txtIdEstablecimientoDestino.Text = oRsEstabNoMINSA.Fields!Codigo
                                        txtIdEstablecimientoDestino.Tag = oRsEstabNoMINSA.Fields!IdEstablecimientoNoMINSA
                                        lblNombreDestinoReferencia.Text = oRsEstabNoMINSA.Fields!nombre
                                    End If
                                    Set oRsEstabNoMINSA = Nothing
                                End If
                           End If
                      End If
                   End If
                   Set DOEstablecimiento = Nothing
                End If
End Sub

Function DestinoAntecionChequeaEnPartos() As Boolean
    DestinoAntecionChequeaEnPartos = False
    Select Case mo_cmbIdDestinoAtencion.BoundText
    Case "65", "20"                     'Emergencia: Citado/Domicilio/
        DestinoAntecionChequeaEnPartos = True
    Case "30", "52", "68"               'Hospitalizacion: Domicilio/SuCAsa/Citado
        DestinoAntecionChequeaEnPartos = True
    End Select
End Function


Function HayDiagnosticosInfeccionAlEgreso() As Boolean
Dim oDOAtencionDiagnostico As DOAtencionDiagnostico
Dim oDODiagnostico As DODiagnostico

    HayDiagnosticosInfeccionAlEgreso = False

    For Each oDOAtencionDiagnostico In mo_Diagnosticos
        If oDOAtencionDiagnostico.IdClasificacionDx = 3 Then    'Diagnostico de egreso
            Set oDODiagnostico = mo_AdminServiciosComunes.DiagnosticosSeleccionarPorId(oDOAtencionDiagnostico.IdDiagnostico)
            If oDODiagnostico.Intrahospitalario Then
                HayDiagnosticosInfeccionAlEgreso = True
            End If
        End If
    Next

End Function
Function HuboDiagnosticoInfeccionAlIngreso() As Boolean
Dim oDODiagnostico As New DODiagnostico
Dim oDOAtencionDiagnostico As DOAtencionDiagnostico

    HuboDiagnosticoInfeccionAlIngreso = False
    
    For Each oDOAtencionDiagnostico In mo_Diagnosticos
        If oDOAtencionDiagnostico.IdClasificacionDx = 2 Then    'Diagnostico de ingreso
            Set oDODiagnostico = mo_AdminServiciosComunes.DiagnosticosSeleccionarPorId(oDOAtencionDiagnostico.IdDiagnostico)
            If oDODiagnostico.Intrahospitalario Then
                HuboDiagnosticoInfeccionAlIngreso = True
            End If
        End If
    Next
    Set oDODiagnostico = Nothing

End Function
Function ObtenerDiagnosticos(lIdDxPrincipal As Long, lIdCausaBasica As Long, lIdCausaIntermedia As Long, lIdCausaFinal As Long, lIdDxIngreso)
    
    lIdDxPrincipal = 0
    lIdCausaBasica = 0
    lIdCausaIntermedia = 0
    lIdCausaFinal = 0
    lIdDxIngreso = 0
    
    Dim lnIdAtencion As Long, lnIdClasificacionDx As Long, lnIdSubClasificacionDx As Long, lnIdUsuario As Long
    Dim lcLabConfHIS As String, lnIdAtencionDiagnostico As Long
    
    Dim oDODiagnostico As DOAtencionDiagnostico
    For Each oDODiagnostico In mo_Diagnosticos
        If oDODiagnostico.IdClasificacionDx = 3 Then
           lnIdAtencionDiagnostico = oDODiagnostico.IdAtencionDiagnostico
           lnIdAtencion = oDODiagnostico.IdAtencionDiagnostico
           lIdDxPrincipal = oDODiagnostico.IdDiagnostico
           lnIdClasificacionDx = oDODiagnostico.IdClasificacionDx
           lnIdSubClasificacionDx = oDODiagnostico.IdSubclasificacionDx
           lnIdUsuario = oDODiagnostico.IdUsuarioAuditoria
           lcLabConfHIS = oDODiagnostico.labConfHIS
        End If
        If oDODiagnostico.IdSubclasificacionDx = 303 Then lIdCausaFinal = oDODiagnostico.IdDiagnostico
        If oDODiagnostico.IdSubclasificacionDx = 304 Then lIdCausaIntermedia = oDODiagnostico.IdDiagnostico
        If oDODiagnostico.IdSubclasificacionDx = 305 Then lIdCausaBasica = oDODiagnostico.IdDiagnostico
        If oDODiagnostico.IdClasificacionDx = 3 Then lIdDxIngreso = oDODiagnostico.IdDiagnostico
    Next
    If lIdDxIngreso = 0 And (lIdDxPrincipal > 0 Or lIdCausaFinal > 0) Then
        Set oDODiagnostico = New DOAtencionDiagnostico
        oDODiagnostico.IdAtencionDiagnostico = lnIdAtencionDiagnostico
        oDODiagnostico.IdAtencion = lnIdAtencion
        oDODiagnostico.IdDiagnostico = IIf(lIdCausaFinal > 0, lIdCausaFinal, lIdDxPrincipal)
        oDODiagnostico.IdClasificacionDx = 2
        oDODiagnostico.IdSubclasificacionDx = 0
        oDODiagnostico.IdUsuarioAuditoria = lnIdUsuario
        oDODiagnostico.labConfHIS = lcLabConfHIS
        mo_Diagnosticos.Add oDODiagnostico
        lIdDxIngreso = IIf(lIdCausaFinal > 0, lIdCausaFinal, lIdDxPrincipal)
    End If
End Function
'-----------------------------------------------------------------------------
'   Cargar datos al objetos de datos
'   Descripci�n:    Seleccionar un registro unico de la tabla CuentasAtencion
'   Par�metros:     Ninguno
'------------------------------------------------------------------------------------
Sub CargaDatosAlObjetosDeDatos()

    'Limpia Dx
    Set mo_Diagnosticos = Nothing
    'Limpia Nacimientos
    Set mo_Nacimientos = Nothing
    'Limpia Transferencias
    Set mo_OcupacionCamas = Nothing
    '
    If txtHoraEgreso <> sighEntidades.HORA_VACIA_HM Then
       If mo_cmbCondicionAlta.BoundText = "4" Then
          'Si el paciente es "fallecido"  --> no debe tener DIAGNOSTICO EGRESO
          'solo Dx de MORTALIDAD
'          ucDiagnosticosEgreso.LimpiarDatos
       Else
          'Si el paciente NO "fallece"  --> se debe tener DIAGNOSTICO EGRESO
          'eliminar los de MORTALIDAD
'          ucDiagnosticosMortalidad.LimpiarDatos
       End If
       
       
       
       
    End If
    

        
    '---------------------------------------------------------------------------------
    '           CARGA DATOS DE LA CUENTA ATENCION
        '---------------------------------------------------------------------------------
    Select Case ml_TipoAccionAdmision
    Case sghAdmisionNormal  'Si el una admisi�n normal de hospitalizacion o de emergencia
        Select Case mi_Opcion
        Case sghAgregar
            ' MsgBox "Romel Opcion agregar"
            With mo_CuentasAtencion
                        .idCuentaAtencion = Me.idCuentaAtencion
                        .IdPaciente = Me.IdPaciente
                        .TotalAsegurado = 0
                        .TotalExonerado = 0
                        .TotalPagado = 0
                        .TotalPorPagar = 0
                        If ml_TipoServicio = sghHospitalizacion Then
                             If wxParametro232 = "S" Then
                                .IdEstado = sghEstadoCuenta.sghNoLlegaAlServicioHospitalizado
                             Else
                                .IdEstado = sghEstadoCuenta.sghAbierto
                             End If
                        Else
                             .IdEstado = sghEstadoCuenta.sghAbierto   'Estado de la cuenta = ABIERTO
                        End If
                        'WCG 10/06
                        '.fechaApertura = IIf(Me.txtFechaIngreso.Text = sighentidades.HORA_VACIA_HM, "", Me.txtFechaIngreso.Text)
                        '.HoraApertura = IIf(Me.txtHoraIngreso.Text = sighentidades.HORA_VACIA_HM, "", Me.txtHoraIngreso.Text)
                        .fechaCierre = 0
                        .HoraCierre = ""
                        .IdUsuarioAuditoria = ml_IdUsuario
            End With
        Case sghModificar
            ' MsgBox "Romel Opcion modificar"
            '******Transferencias
            If lcUltimoCodigoDeServicioTransferido <> "" Then
               If ml_TipoServicio = sghEmergenciaConsultorios Then
                    Dim oDOServicioH1 As New doServicio
                    Set oDOServicioH1 = mo_AdminSErviciosHosp.ServiciosSeleccionarPorCodigo(lcUltimoCodigoDeServicioTransferido)
                    If oDOServicioH1.esObservacionEmergencia = True Then
                       mo_CuentasAtencion.IdEstado = sghEstadoCuenta.sghNoLlegaAlServicioHospitalizado
                    Else
                       mo_CuentasAtencion.IdEstado = 1
                    End If
                    Set oDOServicioH1 = Nothing
               Else
                    mo_CuentasAtencion.IdEstado = sghEstadoCuenta.sghNoLlegaAlServicioHospitalizado
               End If
            End If
        End Select
    End Select
    
   
    '---------------------------------------------------------------------------------
    '           CARGA DATOS DE LA ATENCION
    '---------------------------------------------------------------------------------

    
    
   With mo_Atenciones
           
           .IdDestinoAtencion = Val(mo_cmbIdDestinoAtencion.BoundText)
           
           .FechaEgreso = IIf(Me.txtFechaEgreso = sighEntidades.FECHA_VACIA_DMY, 0, Me.txtFechaEgreso)
           .HoraEgreso = IIf(Me.txtHoraEgreso = sighEntidades.HORA_VACIA_HM, "", Me.txtHoraEgreso)
           .IdUsuarioAuditoria = Me.IdUsuario
               
   
            .FechaEgresoAdministrativo = IIf(Me.txtFechaEgresoAdm = sighEntidades.FECHA_VACIA_DMY, 0, Me.txtFechaEgresoAdm)
            .HoraEgresoAdministrativo = Me.txtHoraEgresoAdm
            .IdCamaEgreso = Val(Me.txtNroCamaEgreso.Tag)
            .IdCondicionAlta = Val(mo_cmbCondicionAlta.BoundText)
      
            If mi_Opcion = sghModificar Then
               If lcUltimoCodigoDeServicioTransferido <> "" Then
                    Dim oDOServicioH As New doServicio
                    Set oDOServicioH = mo_AdminSErviciosHosp.ServiciosSeleccionarPorCodigo(lcUltimoCodigoDeServicioTransferido)
                    .IdServicioEgreso = oDOServicioH.IdServicio
                    .IdCamaEgreso = 0
                    Set oDOServicioH = Nothing
               Else
                   .IdServicioEgreso = Val(Me.txtIdServicioEgreso.Tag)
               End If
            Else
               .IdServicioEgreso = Val(Me.txtIdServicioEgreso.Tag)
            End If
               
            .IdTipoAlta = Val(mo_cmbTipoAlta.BoundText)
            .IdMedicoEgreso = Val(Me.txtIdMedicoEgreso.Tag)
            Me.txtpronostico.Tag = .Pronostico
            Me.txtratamiento.Tag = .RecomendacionesyTratamiento
            Me.txtEnfermedadActual.Tag = .enfermedadactual
            Me.txtNroActaDef.Tag = .nroactadef
            
            Me.txtcuenta.Tag = .IdAtencion
                  
   End With
    '---------------------------------------------------------------------------------
    '           CARGA DATOS DEL PACIENTE
    '---------------------------------------------------------------------------------

    '---------------------------------------------------------------------------------
    '           COMPLETA LOS DATOS DE LA ATENCION
    '---------------------------------------------------------------------------------
    With mo_DoAtencionDatosAdicionales
        .IdMedicoRespNacimiento = Val(Me.txtIdMedicoNacimiento.Tag)
        .IdTipoReferenciaDestino = Val(mo_cmbIdTipoReferenciaDestino.BoundText)
        If .IdTipoReferenciaDestino = 1 Then
             .idEstablecimientoDestino = Val(Me.txtIdEstablecimientoDestino.Tag)
             .IdEstablecimientoNoMinsaDestino = 0
        Else
             .idEstablecimientoDestino = 0
             .IdEstablecimientoNoMinsaDestino = Val(Me.txtIdEstablecimientoDestino.Tag)
        End If
        .TieneNecropsia = IIf(Me.chkSeRealizoNecropsia.Value, True, False)
        .HuboInfeccionIntraHospitalaria = False
        .NroReferenciaDestino = txtReferenciaD.Text
        
        'fcv-06/11/2015 (inicio)
'        mo_Atenciones.IdServicioEgreso
        If ServicioUsaFua(mo_Atenciones.IdServicioEgreso) = True Then
            wxParametro302 = lcBuscaParametro.SeleccionaFilaParametro(302)
            If .idSiasis = 0 Or .SisCodigo = "" And (wxParametro302 = "S" And _
                    mo_Atenciones.IdFuenteFinanciamiento = sghFuenteFinanciamiento.sghFFSIS) Then
                    mo_ReglasSISgalenhos.SisFiliacionesDevuelveKEY lnAfiliacionSIS4, lcSIScodigo, _
                    mo_Paciente.ApellidoPaterno, mo_Paciente.ApellidoMaterno, _
                    mo_Paciente.PrimerNombre, mo_Paciente.FechaNacimiento, _
                                         lcCodigoEstablecimientoAdscripcionSIS
                    .idSiasis = lnAfiliacionSIS4
                    .SisCodigo = lcSIScodigo
            End If
        End If
        'fcv-06/11/2015 (fin)
    End With
 
    'debb2014b
    '---------------------------------------------------------------------------------
    '           CARGA DATOS DE DIAGNOSTICOS DE INGRESO
    '---------------------------------------------------------------------------------
    Me.ucDiagnosticosIngreso.IdUsuario = ml_IdUsuario
    ucDiagnosticosIngreso.TipoDiagnostico = sghHospitalizacionIngreso
    Me.ucDiagnosticosIngreso.CargarDiagnosticosAlObjetoDatos mo_Diagnosticos
    'debb2014b
    '---------------------------------------------------------------------------------
    '           CARGA DATOS DE DIAGNOSTICOS DE EGRESO
    '---------------------------------------------------------------------------------
    Me.ucDiagnosticosEgreso.IdUsuario = ml_IdUsuario
    Me.ucDiagnosticosEgreso.TipoDiagnostico = sghHospitalizacionEgreso
    Me.ucDiagnosticosEgreso.CargarDiagnosticosAlObjetoDatos mo_Diagnosticos
    
    '---------------------------------------------------------------------------------
    '           CARGA DATOS DE DIAGNOSTICOS DE MORTALIDAD
    '---------------------------------------------------------------------------------
   ' cargargrillasDiagMortalidad
'    Me.ucDiagnosticosMortalidad.IdUsuario = ml_IdUsuario
'    Me.ucDiagnosticosMortalidad.TipoDiagnostico = sghHospitalizacionMortalidad
'    Me.ucDiagnosticosMortalidad.CargarDiagnosticosAlObjetoDatos mo_Diagnosticos
'
    'If ml_TipoServicio = sghHospitalizacion Then
        '---------------------------------------------------------------------------------
        '           CARGA DATOS DE NACIMIENTO
        '---------------------------------------------------------------------------------
        Me.ucNacimientoDetalle1.IdUsuario = ml_IdUsuario
        Me.ucNacimientoDetalle1.CargarNacimientosAlObjetoDatos mo_Nacimientos
        
        '---------------------------------------------------------------------------------
        '           CARGA DATOS DE DIAGNOSTICOS DE NACIMIENTO
        '---------------------------------------------------------------------------------
        Me.ucDiagnosticoNacimiento.IdUsuario = ml_IdUsuario
        Me.ucDiagnosticoNacimiento.TipoDiagnostico = sghHospitalizacionNacimiento
        Me.ucDiagnosticoNacimiento.CargarDiagnosticosAlObjetoDatos mo_Diagnosticos
    'End If
    
    '---------------------------------------------------------------------------------
    '           CARGA DATOS DE DIAGNOSTICOS DE COMPLICACIONES
    '---------------------------------------------------------------------------------
    Me.ucDiagnosticoComplicaciones.IdUsuario = ml_IdUsuario
    Me.ucDiagnosticoComplicaciones.TipoDiagnostico = sghHospitalizacionComplicaciones
    Me.ucDiagnosticoComplicaciones.CargarDiagnosticosAlObjetoDatos mo_Diagnosticos
    
    
    
    Dim oDOOcupacion As New DOEstanciaHospitalaria
    oDOOcupacion.IdServicio = mo_Atenciones.IdServicioIngreso
    oDOOcupacion.IdMedicoOrdena = mo_Atenciones.IdMedicoIngreso
    oDOOcupacion.FechaOcupacion = mo_Atenciones.FechaIngreso
    oDOOcupacion.HoraOcupacion = mo_Atenciones.HoraIngreso
    oDOOcupacion.idCama = mo_Atenciones.IdCamaIngreso
    oDOOcupacion.IdUsuarioAuditoria = ml_IdUsuario
    '---------------------------------------------------------------------------------
    '           CARGA DATOS DE TRANSFERENCIAS
    '---------------------------------------------------------------------------------
    Me.ucTransferenciasDetalle1.IdUsuario = ml_IdUsuario
    Me.ucTransferenciasDetalle1.CargaTransferenciasAlObjetosDatos mo_OcupacionCamas, oDOOcupacion, Me.txtFechaEgreso.Text, _
                Me.txtHoraEgreso.Text, 1, 0, lnSecuenciaTransferencia, 0, mo_Atenciones.IdCamaEgreso
    
    
    If ml_TipoServicio = sghEmergenciaConsultorios Or ml_TipoServicio = sghEmergenciaObservacion Then
    '---------------------------------------------------------------------------------
    '           CARGA DATOS DE ATENCIONES DE EMERGENCIA
    '---------------------------------------------------------------------------------
        With mo_AtencionesEmergencia
        End With
    End If

'---------------------------------------------------------------------------------
    '           CARGA DATOS DE ATENCIONES DATOS ADICIONALES
    '---------------------------------------------------------------------------------

    
End Sub
'------------------------------------------------------------------------------------
'        Agregar Datos
'------------------------------------------------------------------------------------




'------------------------------------------------------------------------------------
'        Modificar Datos
'------------------------------------------------------------------------------------

Function ModificarDatos() As Boolean
    If CalculaEstanciaParaPacienteConAltaMedica(mo_Atenciones) = True Then
        Dim oEpisodioClinico As EpisodioClinico
        Dim oRptHistoriaClinicaHosp As New SIGHReportes.clHistoriaClinicaHosp
        oRptHistoriaClinicaHosp.IdAtencion = Me.IdAtencion
        txtcuenta.Text = Me.IdAtencion
'
        
        oEpisodioClinico = EpisodioClinicoDevuelveDatos
        
        ModificarDatos = oDatosAltaMedica.AltaMedicaDatosAdicionalesAgregar(txtcuenta.Text, txtpronostico.Text, txtratamiento.Text, txtEnfermedadActual.Text, txtNroActaDef.Text)
        ModificarDatos = mo_AdminAdmision.RegistrarCuentasEmerHosp(Me.idCuentaAtencion, Me.IdPaciente)
       ' grabarDiagMortalidad
        '
        ModificarDatos = mo_AdminAdmision.AdmisionHospModEGRESO(mo_CuentasAtencion, mo_Atenciones, _
                                                                mo_OcupacionCamas, _
                                                                mo_Diagnosticos, mo_Procedimientos, mo_Examenes, mo_Nacimientos, _
                                                                ml_TipoAccionAdmision, ldFechaEgresoMedicoAnterior, lbPacienteNN, _
                                                                mo_lnIdTablaLISTBARITEMS, mo_lcNombrePc, _
                                                                Me.Caption, _
                                                                oRsEstancia, lnIdNacimientoSeleccionado, _
                                                                mo_DoAtencionDatosAdicionales, _
                                                                mb_EsObservacionEmergencia, _
                                                                oEpisodioClinico)
        ms_MensajeError = mo_AdminAdmision.MensajeError
        grabarDiagMortalidad
        If ms_MensajeError = "" Then
            Dim mo_ReglasFacturacion As New SIGHNegocios.ReglasFacturacion
            mo_ReglasFacturacion.FacturacionCuentasAtencionPtosActualizar mo_Atenciones.idCuentaAtencion, False, 0
            Set mo_ReglasFacturacion = Nothing
            '
            If wxParametro302 = "S" And mo_Atenciones.IdFuenteFinanciamiento = sghFuenteFinanciamiento.sghFFSIS Then
               mo_ReglasSISgalenhos.SisFuaAtencionActualizaDatosDesdeHospEmegCE mo_Atenciones.idCuentaAtencion, _
                                                                      mo_Atenciones.idTipoServicio, mo_Atenciones.IdAtencion, _
                                                                      mo_lnIdTablaLISTBARITEMS, ml_IdUsuario
            End If
        End If
    End If
End Function


'debb-Jamo

Function EpisodioClinicoDevuelveDatos() As EpisodioClinico
        Dim oEpisodioClinico As EpisodioClinico
        oEpisodioClinico.idEpisodio = Me.UcEpisodioClinico1.idEpisodio
        oEpisodioClinico.lbCierreEpisodio = Me.UcEpisodioClinico1.lbCierreEpisodio
        oEpisodioClinico.lbNuevoEpisodio = Me.UcEpisodioClinico1.lbNuevoEpisodio
        EpisodioClinicoDevuelveDatos = oEpisodioClinico
End Function

'------------------------------------------------------------------------------------
'        Eliminar Datos
'------------------------------------------------------------------------------------
Sub CargarDatosAdiconalesAltaMedica()
Dim mo_Atenciones As New ReglasAdmision
Dim oRptHistoriaClinicaHosp As New SIGHReportes.clHistoriaClinicaHosp
Dim rsatenciones As New ADODB.Recordset
oRptHistoriaClinicaHosp.IdAtencion = Me.IdAtencion

Set rsatenciones = mo_Atenciones.ListarDatosAdicionalesAltaMedica(Me.IdAtencion)

With rsatenciones
    On Error Resume Next
    While Not rsatenciones.EOF
            rsatenciones.MoveFirst
          
            Me.txtpronostico = IIf(IsNull(rsatenciones!Pronostico), "", rsatenciones!Pronostico)
            Me.txtratamiento = IIf(IsNull(rsatenciones!RecomendacionesyTratamiento), "", rsatenciones!RecomendacionesyTratamiento)
            Me.txtEnfermedadActual = IIf(IsNull(rsatenciones!enfermedadactual), "", rsatenciones!enfermedadactual)
            
            rsatenciones.MoveNext
    Wend
    
'        If rsatenciones.RecordCount = 0 Then
'            Me.txtpronostico.Text = ""
'            Me.txtratamiento.Text = ""
'        End If

        rsatenciones.Close
End With
End Sub

Sub LimpiarDatos1()
    If txtIdMedicoEgreso.Text = "" And Me.lblNombreMedicoEgreso.Text = "" Then
        txtpronostico.Text = ""
        txtratamiento.Text = ""
        txtEnfermedadActual.Text = ""
    End If
End Sub

Sub CargarDatosAlosControles()


        Dim oConexion As New Connection
        oConexion.CursorLocation = adUseClient
        oConexion.CommandTimeout = 300
        oConexion.Open sighEntidades.CadenaConexion
        'CargaFormaPago
        
        Select Case ml_TipoServicio
        Case 2
            Set mo_cmbIdDestinoAtencion.RowSource = mo_AdminAdmision.TiposDestinoAtencionSeleccionarDestinosDeConsultorioEmergencia
        Case 3
            Set mo_cmbIdDestinoAtencion.RowSource = mo_AdminAdmision.TiposDestinoAtencionSeleccionarDestinosDeHospitalizacion(sghSoloPacHospitalizados)
        End Select
        
        '
        '1do:   CARGAR DATOS DE LA ATENCION
        CargarDatosDelaAtencion oConexion
        
        If mo_Atenciones.IdAtencion = 0 Then
             mb_ExistenDatos = False
             Exit Sub
        End If
        '
        
        Set oRsConcurrencia = mo_AdminAdmision.ObtenerCantidadConcurrenciaPendientesPorCuenta(ml_idCuentaAtencion)
        If oRsConcurrencia.Fields!Cantidad <> 0 Then
          band = True
          If oRsConcurrencia.Fields!Cantidad = 1 Then
           MsgBox "No se puede realizar el alta m�dica. Se Debe corregir " & oRsConcurrencia.Fields!Cantidad & " observacion en el M�dulo de Concurrencia", vbInformation, Me.Caption
           ' btnAceptar.Enabled = False
           '  Me.Visible = False
            
          ' Exit Sub
          Else
           MsgBox "No se puede realizar el alta m�dica. Se Debe corregir " & oRsConcurrencia.Fields!Cantidad & " observaciones en el M�dulo de Concurrencia", vbInformation, Me.Caption
          ' btnAceptar.Enabled = False
         '  Me.Visible = False
         '  Exit Sub
          End If
        Else
        band = False
       ' btnAceptar.Enabled = True
        
        End If
        Set mo_CuentasAtencion = mo_AdminFacturacion.CuentasAtencionSeleccionarPorId(Me.idCuentaAtencion, oConexion)
        If mo_CuentasAtencion.IdEstado <> 1 Or band = True Then
            btnAceptar.Enabled = False

        End If
   
        ml_idCuentaAtencion = mo_CuentasAtencion.idCuentaAtencion
        Me.Caption = "(HC: " & Trim(mo_Pacientes.NroHistoriaClinica) & " " & _
                     Trim(mo_Pacientes.ApellidoPaterno) & " " & Trim(mo_Pacientes.ApellidoMaterno) & _
                    " " & Trim(mo_Pacientes.PrimerNombre) & _
                    ")(Estado Cta: " & mo_ReglasFarmacia.DevuelveEstadoActualDeEstadoCuenta("idEstado=" & mo_CuentasAtencion.IdEstado, oConexion) & _
                    ")(Edad: " & Trim(Str(mo_Atenciones.Edad)) & " " & sighEntidades.EdadDevuelveTipo(mo_Atenciones.IdTipoEdad) & _
                    ")(T.F: " & mo_AdminServiciosComunes.FuentesFinanciamientoDevuelveDescripcion(mo_Atenciones.IdFuenteFinanciamiento) & _
                    ")(Gs: " & IIf(IsNull(mo_Pacientes.GrupoSanguineo), "", mo_Pacientes.GrupoSanguineo) & _
                    ")(Frh: " & IIf(IsNull(mo_Pacientes.FactorRh), "", mo_Pacientes.FactorRh) & ")"
        lblIdAtencion.Caption = mo_Atenciones.IdAtencion
        
        '4to:   PARA VISUALIZAR LA UBICACION DEL PACIENTE AL DIA DE LA ATENCION
        mo_DoUbicacionPaciente.DireccionDomicilio = mo_DoAtencionDatosAdicionales.DireccionDomicilio
        
    
        'debb2014b
        '4to:   CARGAR DATOS DE LOS DIAGNOSTICOS INGRESO POR ATENCION
        Me.ucDiagnosticosIngreso.inicializar
        Me.ucDiagnosticosIngreso.IdAtencion = Me.IdAtencion
        Me.ucDiagnosticosIngreso.TipoDiagnostico = sghHospitalizacionIngreso
        Me.ucDiagnosticosIngreso.CargarDatosDeDiagnosticos oConexion
        'debb2014b
        
        CambioFechaNacimiento Format(mo_Pacientes.FechaNacimiento, sighEntidades.DevuelveFechaSoloFormato_DMY), Format(mo_Pacientes.FechaNacimiento, sighEntidades.DevuelveHoraSoloFormato_HM)
        '5to:   CARGAR DATOS DE LOS DIAGNOSTICOS EGRESO POR ATENCION
        Me.ucDiagnosticosEgreso.IdAtencion = Me.IdAtencion
        Me.ucDiagnosticosEgreso.SexoPaciente = mo_Pacientes.idTipoSexo
        Me.ucDiagnosticosEgreso.CargarDatosDeDiagnosticos oConexion
        
        '6to:   CARGAR DATOS DE LOS DIAGNOSTICOS MORTALIDAD POR ATENCION
        Me.ucDiagnosticosMortalidad.IdAtencion = Me.IdAtencion
        Me.ucDiagnosticosMortalidad.SexoPaciente = mo_Pacientes.idTipoSexo
        Me.ucDiagnosticosMortalidad.CargarDatosDeDiagnosticos oConexion
        
        '7to:   CARGAR DATOS DE LOS DIAGNOSTICOS NACIMIENTO POR ATENCION
        Me.ucDiagnosticoNacimiento.IdAtencion = Me.IdAtencion
        Me.ucDiagnosticoNacimiento.SexoPaciente = mo_Pacientes.idTipoSexo
        Me.ucDiagnosticoNacimiento.CargarDatosDeDiagnosticos oConexion
        
        '8to:   CARGAR DATOS DE LOS DIAGNOSTICOS COMPLICACIONES POR ATENCION
        Me.ucDiagnosticoComplicaciones.IdAtencion = Me.IdAtencion
        Me.ucDiagnosticoComplicaciones.SexoPaciente = mo_Pacientes.idTipoSexo
        Me.ucDiagnosticoComplicaciones.CargarDatosDeDiagnosticos oConexion
        
        '11to:    CARGAR DATOS DE OCUPACION DE EGRESOS
        lnSecuenciaTransferencia = 0
        Me.ucTransferenciasDetalle1.FechaIngreso = CDate(Format(mo_Atenciones.FechaIngreso, sighEntidades.DevuelveFechaSoloFormato_DMY) & " " & mo_Atenciones.HoraIngreso)
        Me.ucTransferenciasDetalle1.IdAtencion = Me.IdAtencion
        Me.ucTransferenciasDetalle1.idCuentaAtencion = mo_Atenciones.idCuentaAtencion
        Me.ucTransferenciasDetalle1.CargarDatosDeTransferencias oConexion
        CompletarDatosDeEgreso mo_Atenciones.IdServicioEgreso, mo_Atenciones.IdCamaEgreso
        
        'If ml_TipoServicio = sghHospitalizacion Then
            '12to:    CARGAR DATOS DE OCUPACION DE CAMAS
            Me.ucNacimientoDetalle1.IdAtencion = Me.IdAtencion
            Me.ucNacimientoDetalle1.CargarDatosDeNacimientos oConexion
        'End If
        
        '13to:    CARGAR DATOS DE ATENCION DE EMREGENCIA
        If ml_TipoServicio = sghEmergenciaConsultorios Or ml_TipoServicio = sghEmergenciaObservacion Then
            CargarDatosDeLaAtencionDeEmergencia oConexion
        End If
        
        '14avo:    CARGAR FECHA DE EGRESO MEDICO, si lo tuviese, para "MODIFICAR"--> con el fin de generar CONSUMO POR DIAS DE ESTANCIA
        ldFechaEgresoMedicoAnterior = CDate(IIf(txtFechaEgreso.Text = sighEntidades.FECHA_VACIA_DMY, "01/01/1900", txtFechaEgreso.Text))
        
        '
        If wxParametro215 = "0" Then 'inhabilita Fecha/hora Administrativa
           txtHoraEgresoAdm.Enabled = False
           txtFechaEgresoAdm.Enabled = False
        End If
        'Ya tuvo movimientos(Farmacia/servicios), no podr� cambiar de plan
        '
        '
        '
        If mi_Opcion <> sghAgregar Then
           Me.UcEpisodioClinico1.IdPaciente = mo_Atenciones.IdPaciente
           Me.UcEpisodioClinico1.IdAtencion = mo_Atenciones.IdAtencion
           Me.UcEpisodioClinico1.inicializar
           Me.UcEpisodioClinico1.Limpiar
           Me.UcEpisodioClinico1.CargaEpisodiosHistoricos
           If Me.txtFechaEgreso <> sighEntidades.FECHA_VACIA_DMY Then
              Me.UcEpisodioClinico1.CargarDatosAlosControles oConexion
           End If
        End If
        '
        oConexion.Close
        Set oConexion = Nothing
        '
        HaceVisibleOnoBotonFUA
        If mo_Atenciones.IdDestinoAtencion > 0 Then
          mo_cmbIdDestinoAtencion.BoundText = mo_Atenciones.IdDestinoAtencion
        End If
        
End Sub



Sub CargarDatosDeLasAtencionesPadres()
    
    '---------------------------------------------------------------------------------
    'CARGAR DATOS DE LA ATENCION PADRE SI ES QUE HUBIERA
    '---------------------------------------------------------------------------------
    Dim oConexion As New Connection
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    Select Case ml_TipoAccionAdmision

    Case sghIngresarUnAlojamientoConjunto
    
        Set mo_AtencionPadre = mo_AdminAdmision.AtencionesSeleccionarPorId(ml_IdAtencionPadre, oConexion)
        Set mo_CuentasAtencion = mo_AdminFacturacion.CuentasAtencionSeleccionarPorId(mo_AtencionPadre.idCuentaAtencion, oConexion)
        
    Case sghEnviarAObservacion
        
        Set mo_AtencionPadre = mo_AdminAdmision.AtencionesSeleccionarPorId(ml_IdAtencionPadre, oConexion)
        mo_AtencionPadre.FechaEgreso = Format(Date, sighEntidades.DevuelveFechaSoloFormato_DMY)
        mo_AtencionPadre.HoraEgreso = Format(Now, sighEntidades.DevuelveHoraSoloFormato_HM)
        mo_AtencionPadre.IdTipoAlta = 5         'Paciente trasladado a observacion de emergencia
        mo_AtencionPadre.IdCondicionAlta = 3    'Paciente inalterado
        'Se supone que a observacion siempre llegan desde el consultorio
        mo_AtencionPadre.IdDestinoAtencion = 22
        
        Set mo_CuentasAtencion = mo_AdminFacturacion.CuentasAtencionSeleccionarPorId(mo_AtencionPadre.idCuentaAtencion, oConexion)
        
    Case sghTrasladarAHospitalizacion
        
        Set mo_AtencionPadre = mo_AdminAdmision.AtencionesSeleccionarPorId(ml_IdAtencionPadre, oConexion)
        mo_AtencionPadre.FechaEgreso = Format(Date, sighEntidades.DevuelveFechaSoloFormato_DMY)
        mo_AtencionPadre.HoraEgreso = Format(Now, sighEntidades.DevuelveHoraSoloFormato_HM)
        mo_AtencionPadre.IdTipoAlta = 6         'Paciente trasladado a hospitalizaci�n
        mo_AtencionPadre.IdCondicionAlta = 3    'Paciente inalterado
        
        'Si viene a hospitalizarse desde de observacion de emergencia
        If mo_AtencionPadre.idTipoServicio = sghEmergenciaConsultorios Then
            mo_AtencionPadre.IdDestinoAtencion = 21
        End If
        
        'Si viene a hospitalizarse desde consultorio de emergencia
        If mo_AtencionPadre.idTipoServicio = sghEmergenciaObservacion Then
            mo_AtencionPadre.IdDestinoAtencion = 41
        End If
        
        Set mo_CuentasAtencion = mo_AdminFacturacion.CuentasAtencionSeleccionarPorId(mo_AtencionPadre.idCuentaAtencion, oConexion)
        
    End Select
    oConexion.Close
    Set oConexion = Nothing
End Sub

Sub CompletarDatosDeEgreso(lIdServicioEgreso As Long, lIdCamaEgreso As Long)
Dim oDOCama As New DOCama
Dim oDOServicio As New doServicio
Dim oConexion As New Connection
        oConexion.Open sighEntidades.CadenaConexion
        oConexion.CursorLocation = adUseClient
        Set oDOCama = mo_AdminHoteleria.CamasSeleccionarPorId(lIdCamaEgreso, oConexion)
        Me.txtNroCamaEgreso = oDOCama.Codigo
        Me.txtNroCamaEgreso.Tag = oDOCama.idCama
        mb_EsObservacionEmergencia = False
        Set oDOServicio = mo_AdminSErviciosHosp.ServiciosSeleccionarPorId(lIdServicioEgreso, oConexion)
        If Not oDOServicio Is Nothing Then
            Me.txtIdServicioEgreso.Tag = oDOServicio.IdServicio
            Me.txtIdServicioEgreso.Text = oDOServicio.Codigo
            Me.lblNombreServicioEgreso = oDOServicio.nombre
            Me.lblNombreServicioEgreso.Tag = oDOServicio.IdEspecialidad
            mb_EsObservacionEmergencia = oDOServicio.esObservacionEmergencia
            If mb_EsObservacionEmergencia = True Then    '09/08/2011
               Me.txtNroCamaEgreso.Visible = True
               Me.lblNroCamaEgreso.Visible = True
            End If
        Else
            Me.txtIdServicioEgreso.Tag = ""
            Me.lblNombreServicioEgreso = ""
            Me.lblNombreServicioEgreso.Tag = ""
        End If
        
        oConexion.Close
        Set oConexion = Nothing
        Set oDOCama = Nothing
        Set oDOServicio = Nothing
End Sub
Sub CargarDatosDeLaAtencionDeEmergencia(oConexion As Connection)

        Me.IdAtencionEmergencia = mo_AdminAdmision.AtencionesEmergenciaSeleccionarIdPorIdAtencion(ml_IdAtencion, oConexion)
        If Me.IdAtencionEmergencia = 0 Then
             Exit Sub
        End If
        
        Set mo_AtencionesEmergencia = mo_AdminAdmision.AtencionesEmergenciaSeleccionarPorId(Me.IdAtencionEmergencia, oConexion)
        If mo_AdminAdmision.MensajeError <> "" Then
             MsgBox "No se pudo obtener los datos + Chr(13) + mo_AdminServiciosComunes.MensajeError, vbInformation, Me.Caption"
             Exit Sub
        End If
        
        If Not mo_AtencionesEmergencia Is Nothing Then
            With mo_AtencionesEmergencia
            End With
        End If

End Sub

Sub CargarDatosDelaAtencion(oConexion As Connection)
Dim oDoMedico As New DOMedico
Dim oDOEmpleado As New DOEmpleado
Dim oDOEspecialidades As New Collection
Dim oDOServicio As New doServicio
Dim lcEstadoAtencion As String
        If lbCargaAlaVezCitaPacienteAtencionDA = False Then
           Set mo_Atenciones = mo_AdminAdmision.AtencionesSeleccionarPorId(Me.IdAtencion, oConexion)
           If mo_Atenciones.IdAtencion = 0 Then
                'El registro ha sido eliminado, pero no se hizo el refresh
                 mb_ExistenDatos = False
                 Exit Sub
           End If
        Else
           mo_Atenciones.IdAtencion = Me.IdAtencion
           mb_ExistenDatos = mo_AdminAdmision.AtencionesPacientesCitasDatosadicionalesSeleccionarPorId(mo_Pacientes, _
                                                mo_Atenciones, mo_DoAtencionDatosAdicionales, _
                                                oConexion, mo_CuentasAtencion, False)
           If mo_Atenciones.IdAtencion = 0 Then
                'El registro ha sido eliminado, pero no se hizo el refresh
                 mb_ExistenDatos = False
                 Exit Sub
           End If
        End If
        If mo_AdminAdmision.MensajeError <> "" Then
             MsgBox "No se pudo obtener los datos + Chr(13) + mo_AdminServiciosComunes.MensajeError, vbInformation, Me.Caption"
             mb_ExistenDatos = False
             Exit Sub
        End If
        
        If Not mo_Atenciones Is Nothing Then
           With mo_Atenciones
                Me.IdAtencion = .IdAtencion
                Me.IdPaciente = .IdPaciente
                
                mo_cmbIdDestinoAtencion.BoundText = .IdDestinoAtencion
                
                Me.txtIdMedicoEgreso.Tag = .IdMedicoEgreso
             
                Me.IdEspecialidad = .IdEspecialidadMedico
                                                              
                Me.txtHoraEgreso.Text = IIf(.HoraEgreso = "", sighEntidades.HORA_VACIA_HM, .HoraEgreso)
                Me.txtFechaEgreso.Text = IIf(.FechaEgreso = 0, sighEntidades.FECHA_VACIA_DMY, .FechaEgreso)
                
                'Se guarda en estas variables para validar si el paciente ya esta de alta o no
                Me.txtHoraEgreso.Tag = Me.txtHoraEgreso.Text
                Me.txtFechaEgreso.Tag = Me.txtFechaEgreso.Text
                
                Me.ucNacimientoDetalle1.FechaNacimiento = mo_Pacientes.FechaNacimiento
                Me.ucNacimientoDetalle1.idTipoSexo = mo_Pacientes.idTipoSexo
                Me.ucNacimientoDetalle1.NroHijo = mo_Pacientes.NroOrdenHijo
                               
                
                If mo_AdminProgramacion.MedicosSeleccionarPorId(.IdMedicoEgreso, oDoMedico, oDOEmpleado, oDOEspecialidades, oConexion) Then
                    Me.txtIdMedicoEgreso = oDOEmpleado.CodigoPlanilla
                    Me.lblNombreMedicoEgreso = oDOEmpleado.ApellidoPaterno + " " + oDOEmpleado.ApellidoMaterno + " " + oDOEmpleado.Nombres
                Else
                    Me.lblNombreMedicoEgreso = ""
                    txtIdMedicoEgreso.Text = ""
                End If
                
                If mo_AdminProgramacion.MedicosSeleccionarPorId(mo_DoAtencionDatosAdicionales.IdMedicoRespNacimiento, oDoMedico, oDOEmpleado, oDOEspecialidades, oConexion) Then
                    Me.txtIdMedicoNacimiento = oDOEmpleado.CodigoPlanilla
                    Me.lblNombreMedicoNacimiento = oDOEmpleado.ApellidoPaterno + " " + oDOEmpleado.ApellidoMaterno + " " + oDOEmpleado.Nombres
                Else
                    Me.lblNombreMedicoNacimiento = ""
                End If
                
                
                Set oDOServicio = mo_AdminSErviciosHosp.ServiciosSeleccionarPorId(.IdServicioIngreso, oConexion)
                If Not oDOServicio Is Nothing Then
                    lcElServicioUsaGalenHos = IIf(oDOServicio.UsaGalenHos = True, "S", "N")
                    Me.IdEspecialidad = oDOServicio.IdEspecialidad
                Else
                End If
                If .FechaEgresoAdministrativo = 0 Then
                   Me.txtFechaEgresoAdm = sighEntidades.FECHA_VACIA_DMY
                Else
                   Me.txtFechaEgresoAdm.Text = Format(.FechaEgresoAdministrativo, sighEntidades.DevuelveFechaSoloFormato_DMY)
                End If
                If sighEntidades.EsHora(.HoraEgresoAdministrativo) Then
                   Me.txtHoraEgresoAdm = IIf(.HoraEgresoAdministrativo = "", sighEntidades.HORA_VACIA_HM, Format(.HoraEgresoAdministrativo, sighEntidades.DevuelveHoraSoloFormato_HM))
                Else
                   Me.txtHoraEgresoAdm = sighEntidades.HORA_VACIA_HM
                End If
                mo_cmbCondicionAlta.BoundText = .IdCondicionAlta
                mo_cmbTipoAlta.BoundText = .IdTipoAlta
                
                'Cama de ingreso
                                         
                
                'WCG comentado por facturacion
                Me.ucNacimientoDetalle1.FechaIngreso = IIf(.FechaIngreso = 0, sighEntidades.FECHA_VACIA_DMY, .FechaIngreso)
                
                
                'Me.chkSeRealizoNecropsia.Value = IIf(.TieneNecropsia, 1, 0)
                
                Select Case .IdEstadoAtencion
                Case 0 Or band = True
                    lcEstadoAtencion = "Anulado"
                    btnAceptar.Enabled = False
                Case 1
                    lcEstadoAtencion = "Registrado"
                Case 2 Or band = True
                    lcEstadoAtencion = "Cerrado"
                    btnAceptar.Enabled = False
                End Select
                
                
                lnIdPlanAnterior = .IdFuenteFinanciamiento
                lnIdTipoFinanciamientoAnterior = .IdFormaPago
                ml_ldFechaIngreso = .FechaIngreso
                ml_lcHoraIngreso = .HoraIngreso
                ml_TipoServicio = .idTipoServicio
                ml_IdFuenteFinanciamiento = .IdFuenteFinanciamiento
                ml_IdViasAdmision = .IdOrigenAtencion
                mb_ExistenDatos = True
           End With
'           Me.ucNacimientoDetalle1.FechaIngreso = CDate(Format(ml_ldFechaIngreso, sighentidades.DevuelveFechaSoloFormato_DMY) & " " & ml_lcHoraIngreso)
           Me.ucNacimientoDetalle1.FechaIngreso = Format(ml_ldFechaIngreso, sighEntidades.DevuelveFechaSoloFormato_DMY)
           Me.ucNacimientoDetalle1.HoraIngreso = ml_lcHoraIngreso
           '
           
           
           If lbCargaAlaVezCitaPacienteAtencionDA = False Then
              Set mo_DoAtencionDatosAdicionales = mo_AdminAdmision.AtencionesDatosAdicionalesSeleccionarPorId(Me.IdAtencion, oConexion)
           End If
           With mo_DoAtencionDatosAdicionales
                Me.txtIdMedicoNacimiento.Tag = .IdMedicoRespNacimiento
                mo_cmbIdTipoReferenciaDestino.BoundText = .IdTipoReferenciaDestino
                CompletarDatosDelEstablecimientoEnElLoad .idEstablecimientoDestino, .IdEstablecimientoNoMinsaDestino, txtIdEstablecimientoDestino, lblNombreDestinoReferencia, .IdTipoReferenciaDestino
                txtReferenciaD.Text = IIf(IsNull(.NroReferenciaDestino), "", .NroReferenciaDestino)
                Me.chkSeRealizoNecropsia.Value = IIf(.TieneNecropsia, 1, 0)
                
                lnAfiliacionSIS4 = .idSiasis
                lcSIScodigo = .SisCodigo
           End With
           'ESTOS DATOS SE UTILIZARAN MAS ADELANTE PARA ACTUALIZAR LA UBICACION DE PACIENTE
           Dim oPacientesTmp As New SIGHComun.doPaciente
           If lbCargaAlaVezCitaPacienteAtencionDA = False Then
              Set oPacientesTmp = mo_AdminAdmision.PacientesSeleccionarPorId(ml_IdPaciente, oConexion)
           Else
              Set oPacientesTmp = mo_Pacientes
           End If
           If mo_AdminAdmision.MensajeError <> "" Then
                 MsgBox "No se pudo obtener los datos" + Chr(13) + mo_AdminAdmision.MensajeError, vbInformation, "Datos de paciente"
                 Exit Sub
           End If
           If Not oPacientesTmp Is Nothing Then
'                Me.Caption = Trim(Me.Caption) & "  (HC: " & Trim(oPacientesTmp.NroHistoriaClinica) & " " & _
'                             Trim(oPacientesTmp.ApellidoPaterno) & " " & Trim(oPacientesTmp.ApellidoMaterno) & _
'                            " " & Trim(oPacientesTmp.PrimerNombre) & ") (Estado: " & lcEstadoAtencion & _
'                            ")(Gs: " & IIf(IsNull(oPacientesTmp.GrupoSanguineo), "", oPacientesTmp.GrupoSanguineo) & _
'                            ", Frh: " & IIf(IsNull(oPacientesTmp.FactorRh), "", oPacientesTmp.FactorRh) & ")"
                With oPacientesTmp
                    mo_DoUbicacionPaciente.IdPaisDomicilio = .IdPaisDomicilio
                    mo_DoUbicacionPaciente.IdCentroPobladoDomicilio = .IdCentroPobladoDomicilio
                    
                    mo_DoUbicacionPaciente.IdPaisProcedencia = .IdPaisProcedencia
                    mo_DoUbicacionPaciente.IdCentroPobladoProcedencia = .IdCentroPobladoProcedencia
                    
                    mo_DoUbicacionPaciente.DireccionDomicilio = .DireccionDomicilio
                End With
           End If
           Set oPacientesTmp = Nothing
           '
       Else
           mb_ExistenDatos = False
           Exit Sub
       End If
       
        Set oDoMedico = Nothing
        Set oDOEmpleado = Nothing
        Set oDOEspecialidades = Nothing
        Set oDOServicio = Nothing

End Sub


'------------------------------------------------------------------------------------
'   Llenar Datos Al Formulario
'   Descripci�n:    Seleccionar un registro unico de la tabla CuentasAtencion
'   Par�metros:     Ninguno
'------------------------------------------------------------------------------------

Sub LimpiarFormulario()

           'LIMPIAR DATOS DE LA CUENTA DE ATENCION
           Me.idCuentaAtencion = 0
           Me.IdAtencion = 0
           
           'LIMPIAR DATOS DE LA ATENCION
            
           Me.IdAtencion = 0
           Me.IdAtencionEmergencia = 0
           
           
End Sub
'-----------------------------------------------------------------------------------------
'-----------------------------------------------------------------------------------------
'*****************************************************************************************
'                               EVENTOS DE LA ATENCION
'*****************************************************************************************
'-----------------------------------------------------------------------------------------
'-----------------------------------------------------------------------------------------
Sub CompletarDatosDeDiagnostico(txtCodigoDx As TextBox, lblDescripcionDx As TextBox)
Dim oBusqueda As New SIGHNegocios.BuscaDiagnosticos
Dim oDODiagnostico As DODiagnostico

    oBusqueda.MostrarFormulario
    
    If oBusqueda.BotonPresionado = sghAceptar Then
        Set oDODiagnostico = mo_AdminServiciosComunes.DiagnosticosSeleccionarPorId(oBusqueda.IdRegistroSeleccionado)
        If Not oDODiagnostico Is Nothing Then
            txtCodigoDx.Text = oDODiagnostico.CodigoCIE2004
            txtCodigoDx.Tag = oDODiagnostico.IdDiagnostico
            lblDescripcionDx = oDODiagnostico.Descripcion
        Else
            txtCodigoDx.Text = ""
            txtCodigoDx.Tag = ""
            lblDescripcionDx = ""
        End If
    End If
    Set oBusqueda = Nothing
End Sub
Sub CompletarDatosDeDiagnosticoEnELLostFocus(txtCodigoDx As TextBox, lblDescripcionDx As TextBox)
    
    txtCodigoDx.Text = UCase(txtCodigoDx.Text)

   If txtCodigoDx.Text <> "" Then
    Dim oDODiagnostico As DODiagnostico
        Set oDODiagnostico = mo_AdminServiciosComunes.DiagnosticosSeleccionarPorCodigoCIE2004(txtCodigoDx.Text, True)
        If Not oDODiagnostico Is Nothing Then
            txtCodigoDx.Tag = oDODiagnostico.IdDiagnostico
            lblDescripcionDx = oDODiagnostico.Descripcion
        Else
            txtCodigoDx.Tag = ""
            lblDescripcionDx = ""
        End If
   End If

End Sub
Sub CompletarDatosDeMedico(txtMedico As TextBox, lblNombreMedico As TextBox, lIdEspecialidad As Long, lcFiltraMedico As String, ldFechaProgramada As Date, lcHoraProgramada As String, lnIdTipoServicio As Long)
'Dim oBusqueda As New MedicosBusqueda
Dim oBusqueda As New SIGHNegocios.BuscaMedicos
Dim oDoMedico As New DOMedico
Dim oDOEmpleado As New DOEmpleado
Dim oDOEspecialidades As New Collection
Dim oConexion As New Connection
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
     
    oBusqueda.IdEspecialidad = lIdEspecialidad
    oBusqueda.FechaProgramada = ldFechaProgramada
    oBusqueda.HoraProgramada = lcHoraProgramada
    oBusqueda.idTipoServicio = lnIdTipoServicio
    If mi_Opcion = sghAgregar Then
        oBusqueda.NombreMedico = lcFiltraMedico
    End If
    'oBusqueda.Show 1
    oBusqueda.MostrarFormulario
    If oBusqueda.BotonPresionado = sghAceptar Then
        If mo_AdminProgramacion.MedicosSeleccionarPorId(oBusqueda.IdRegistroSeleccionado, oDoMedico, oDOEmpleado, oDOEspecialidades, oConexion) Then
            txtMedico.Text = oDOEmpleado.CodigoPlanilla
            txtMedico.Tag = oDoMedico.idMedico
            lblNombreMedico = oDOEmpleado.ApellidoPaterno + " " + oDOEmpleado.ApellidoMaterno + " " + oDOEmpleado.Nombres
        End If
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oBusqueda = Nothing
    Set oDoMedico = Nothing
    Set oDOEmpleado = Nothing
    Set oDOEspecialidades = Nothing
End Sub

Sub CompletarDatosDeMedicoEgreso(txtMedico As TextBox, lblNombreMedico As TextBox, lIdEspecialidad As Long, lcFiltraMedico As String, ldFechaProgramada As Date, lcHoraProgramada As String, lnIdTipoServicio As Long)
'Dim oBusqueda As New MedicosBusqueda
Dim oBusqueda As New SIGHNegocios.BuscaMedicos
Dim oDoMedico As New DOMedico
Dim oDOEmpleado As New DOEmpleado
Dim oDOEspecialidades As New Collection
Dim oConexion As New Connection
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient

'    txtMedico.Tag = "" 'Actualizado 10102014
'    lblNombreMedico.Text = "" 'Actualizado 10102014

    oBusqueda.IdEspecialidad = lIdEspecialidad
    oBusqueda.NombreMedico = lcFiltraMedico
    oBusqueda.FechaProgramada = ldFechaProgramada
    oBusqueda.HoraProgramada = lcHoraProgramada
    oBusqueda.idTipoServicio = lnIdTipoServicio
    'oBusqueda.Show 1
    oBusqueda.MostrarFormulario
    If oBusqueda.BotonPresionado = sghAceptar Then
        If mo_AdminProgramacion.MedicosSeleccionarPorId(oBusqueda.IdRegistroSeleccionado, oDoMedico, oDOEmpleado, oDOEspecialidades, oConexion) Then
            txtMedico.Text = oDOEmpleado.CodigoPlanilla
            txtMedico.Tag = oDoMedico.idMedico
            lblNombreMedico = oDOEmpleado.ApellidoPaterno + " " + oDOEmpleado.ApellidoMaterno + " " + oDOEmpleado.Nombres
        End If
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oBusqueda = Nothing
    Set oDoMedico = Nothing
    Set oDOEmpleado = Nothing
    Set oDOEspecialidades = Nothing
End Sub
Sub CompletarDatosDeMedicoEnElLostFocus(txtMedico As TextBox, lblNombreMedico As TextBox)
Dim oMedicosEspecialidad As New Collection
    txtMedico = Trim(txtMedico)
    If txtMedico <> "" Then
        Dim oDOEmpleado As New DOEmpleado
        Dim oDoMedico As New DOMedico
        If mo_AdminProgramacion.MedicosSeleccionarPorCodigo1(CStr(txtMedico), oDoMedico, oDOEmpleado, oMedicosEspecialidad) Then
            txtMedico.Tag = oDoMedico.idMedico
            Set oDOEmpleado = mo_AdminServiciosComunes.EmpleadosSeleccionarPorId(oDoMedico.IdEmpleado)
            lblNombreMedico = oDOEmpleado.ApellidoPaterno + " " + oDOEmpleado.ApellidoMaterno + " " + oDOEmpleado.Nombres
        Else
            txtMedico.Tag = ""
            lblNombreMedico = ""
        End If
        Set oDOEmpleado = Nothing
        Set oDoMedico = Nothing
    Else
    End If
    Set oMedicosEspecialidad = Nothing
End Sub

Sub CompletarDatosDeServicio(txtIdServicio As TextBox, lblDescripcionServicio As TextBox, lcFiltraServicio As String)
Dim oBusqueda As New SIGHNegocios.BuscaServicioHosp
Dim oDOServicio As New doServicio
Dim oConexion As New Connection
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    oBusqueda.idTipoServicio = ml_TipoServicio
    oBusqueda.HabilitarTipoServicio = False
    If mi_Opcion = sghAgregar Then
        oBusqueda.NombreServicio = lcFiltraServicio
    End If
    oBusqueda.MostrarFormulario
    If oBusqueda.BotonPresionado = sghAceptar Then
        Set oDOServicio = mo_AdminSErviciosHosp.ServiciosSeleccionarPorId(oBusqueda.IdRegistroSeleccionado, oConexion)
        If Not oDOServicio Is Nothing Then
            If ml_TipoServicio = oDOServicio.idTipoServicio Then
                lcElServicioUsaGalenHos = IIf(oDOServicio.UsaGalenHos = True, "S", "N")
                txtIdServicio.Text = oDOServicio.Codigo
                txtIdServicio.Tag = oDOServicio.IdServicio
                lblDescripcionServicio = oDOServicio.nombre
                lblDescripcionServicio.Tag = oDOServicio.IdEspecialidad
                If ml_TipoServicio = sghEmergenciaConsultorios Then   '09/08/2011
                    mb_EsObservacionEmergencia = False
                    If oDOServicio.esObservacionEmergencia = True Then
                        mb_EsObservacionEmergencia = True
                    End If
                End If
            Else
                MsgBox "El servicio seleccionado no pertenece a emergencia", vbInformation, Me.Caption
                txtIdServicio.Text = ""
                txtIdServicio.Tag = ""
                lblDescripcionServicio = ""
                lblDescripcionServicio.Tag = ""
                lcElServicioUsaGalenHos = "N"
            End If
        End If
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oBusqueda = Nothing
    Set oDOServicio = Nothing
    
End Sub
Sub CompletarDatosDeServicioEnElLostFocus(txtIdServicio As TextBox, lblDescripcionServicio As TextBox)
    
    txtIdServicio.Text = UCase(txtIdServicio.Text)
    If txtIdServicio.Text <> "" Then
        Dim oDOServicio As doServicio
        Set oDOServicio = mo_AdminSErviciosHosp.ServiciosSeleccionarPorCodigo(txtIdServicio.Text)
        If Not oDOServicio Is Nothing Then
            If ml_TipoServicio = oDOServicio.idTipoServicio Then
                txtIdServicio.Tag = oDOServicio.IdServicio
                lblDescripcionServicio = oDOServicio.nombre
                lblDescripcionServicio.Tag = oDOServicio.IdEspecialidad
            Else
                MsgBox "El servicio ingresado no pertenece es de emergencia", vbInformation, Me.Caption
                txtIdServicio.Tag = ""
                lblDescripcionServicio = ""
                lblDescripcionServicio.Tag = ""
            End If
        Else
            txtIdServicio.Tag = ""
            lblDescripcionServicio = ""
            lblDescripcionServicio.Tag = ""
        End If
   End If

End Sub
Sub CompletarDatosDeEstablecimiento(txtIdEstablecimiento As TextBox, lblNombreEstablecimiento As TextBox, lTipoReferencia As Long)
    
    If lTipoReferencia = 1 Then
        Dim oBusqueda As New SIGHNegocios.BuscaEstablecimientos
        Dim oDoEstablecimiento As New DOEstablecimiento
        oBusqueda.MostrarFormulario
        If oBusqueda.BotonPresionado = sghAceptar Then
        
            Set oDoEstablecimiento = mo_AdminServiciosComunes.EstablecimientosSeleccionarPorId(oBusqueda.IdRegistroSeleccionado)
            If Not oDoEstablecimiento Is Nothing Then
                txtIdEstablecimiento.Tag = oDoEstablecimiento.IdEstablecimiento
                txtIdEstablecimiento.Text = oDoEstablecimiento.Codigo
                lblNombreEstablecimiento = oDoEstablecimiento.nombre
            Else
                txtIdEstablecimiento.Tag = ""
                txtIdEstablecimiento.Text = ""
                lblNombreEstablecimiento = ""
            End If
        End If
        Set oBusqueda = Nothing
        Set oDoEstablecimiento = Nothing
    Else
        Dim oBusquedaNM As New SIGHNegocios.BuscaEstablecNoMinsa
        Dim oDoEstablecimientoNM As New DOEstablecimientoNoMinsa
        oBusquedaNM.lcNombrePc = mo_lcNombrePc
        oBusquedaNM.IdUsuario = ml_IdUsuario
        oBusquedaNM.MostrarFormulario
        If oBusquedaNM.BotonPresionado = sghAceptar Then
            Set oDoEstablecimientoNM = mo_AdminServiciosComunes.EstablecimientosNoMinsaSeleccionarPorId(oBusquedaNM.IdRegistroSeleccionado)
            If Not oDoEstablecimientoNM Is Nothing Then
                txtIdEstablecimiento.Tag = oDoEstablecimientoNM.IdEstablecimientoNoMINSA
                txtIdEstablecimiento.Text = oDoEstablecimientoNM.IdEstablecimientoNoMINSA
                lblNombreEstablecimiento = oDoEstablecimientoNM.nombre
            Else
                txtIdEstablecimiento.Tag = ""
                txtIdEstablecimiento.Text = ""
                lblNombreEstablecimiento = ""
            End If
        End If
        Set oBusquedaNM = Nothing
        Set oDoEstablecimientoNM = Nothing
    End If

End Sub
Sub CompletarDatosDelEstablecimientoEnElLostFocus(txtIdEstablecimiento As TextBox, lblNombreEstablecimiento As TextBox, lTipoReferencia As Long)
    
    If txtIdEstablecimiento <> "" Then
        If lTipoReferencia = 1 Then
                Dim oDoEstablecimiento As New DOEstablecimiento
                If mo_AdminServiciosComunes.EstablecimientosSeleccionarPorCodigo(txtIdEstablecimiento.Text, oDoEstablecimiento) Then
                    txtIdEstablecimiento.Tag = oDoEstablecimiento.IdEstablecimiento
                    txtIdEstablecimiento.Text = oDoEstablecimiento.Codigo
                    lblNombreEstablecimiento = oDoEstablecimiento.nombre
                Else
                    txtIdEstablecimiento.Tag = ""
                    txtIdEstablecimiento = ""
                    lblNombreEstablecimiento = ""
                End If
                Set oDoEstablecimiento = Nothing
        Else
                Dim oDOEstablecimientoNoMinsa As New DOEstablecimientoNoMinsa
                Set oDOEstablecimientoNoMinsa = mo_AdminServiciosComunes.EstablecimientosNoMinsaSeleccionarPorId(txtIdEstablecimiento.Text)
                If Not oDOEstablecimientoNoMinsa Is Nothing Then
                    txtIdEstablecimiento.Tag = oDOEstablecimientoNoMinsa.IdEstablecimientoNoMINSA
                    txtIdEstablecimiento.Text = oDOEstablecimientoNoMinsa.IdEstablecimientoNoMINSA
                    lblNombreEstablecimiento = oDOEstablecimientoNoMinsa.nombre
                Else
                    txtIdEstablecimiento.Tag = ""
                    txtIdEstablecimiento = ""
                    lblNombreEstablecimiento = ""
                End If
                Set oDOEstablecimientoNoMinsa = Nothing
        End If
    End If

End Sub
Sub CompletarDatosDelEstablecimientoEnElLoad(lIdEstablecimiento As Long, lIdEstablecimientoNoMinsa As Long, txtIdEstablecimiento As TextBox, lblNombreEstablecimiento As TextBox, lTipoReferencia As Long)
                
    If lTipoReferencia = 1 Then
        Dim oDoEstablecimiento As New DOEstablecimiento
         Set oDoEstablecimiento = mo_AdminServiciosComunes.EstablecimientosSeleccionarPorId(lIdEstablecimiento)
         If Not oDoEstablecimiento Is Nothing Then
             txtIdEstablecimiento.Text = oDoEstablecimiento.Codigo
             txtIdEstablecimiento.Tag = oDoEstablecimiento.IdEstablecimiento
             lblNombreEstablecimiento = oDoEstablecimiento.nombre
        Else
             txtIdEstablecimiento.Text = ""
             txtIdEstablecimiento.Tag = ""
             lblNombreEstablecimiento = ""
        End If
        Set oDoEstablecimiento = Nothing
    Else
        Dim oDOEstablecimientoNoMinsa As New DOEstablecimientoNoMinsa
         Set oDOEstablecimientoNoMinsa = mo_AdminServiciosComunes.EstablecimientosNoMinsaSeleccionarPorId(lIdEstablecimientoNoMinsa)
         If Not oDOEstablecimientoNoMinsa Is Nothing Then
             txtIdEstablecimiento.Text = oDOEstablecimientoNoMinsa.IdEstablecimientoNoMINSA
             txtIdEstablecimiento.Tag = oDOEstablecimientoNoMinsa.IdEstablecimientoNoMINSA
             lblNombreEstablecimiento = oDOEstablecimientoNoMinsa.nombre
        Else
             txtIdEstablecimiento.Text = ""
             txtIdEstablecimiento.Tag = ""
             lblNombreEstablecimiento = ""
         End If
         Set oDOEstablecimientoNoMinsa = Nothing
    End If

End Sub


Sub SePrecionoF2EnDx(lnKeyCode As Integer)
    On Error Resume Next
    Select Case lnKeyCode
    Case vbKeyTab
       If btnAceptar.Enabled Then btnAceptar.SetFocus
    Case vbKeyF2
       If btnAceptar.Enabled Then btnAceptar_Click
    Case Else
       AdministrarKeyPreview lnKeyCode
    End Select

End Sub

Private Sub txtNroActaDef_KeyDown(KeyCode As Integer, Shift As Integer)
   mo_Teclado.RealizarNavegacion KeyCode, txtNroActaDef
   AdministrarKeyPreview KeyCode
End Sub
Private Sub txtNroActaDef_KeyPress(KeyAscii As Integer)
   If Not mo_Teclado.CodigoAsciiEsEspecial(KeyAscii) Then
       If Not mo_Teclado.CodigoAsciiEsNumero(KeyAscii) Then
           KeyAscii = 0
       End If

   End If

End Sub

Private Sub ucDiagnosticosEgreso_SePresionoTeclaEspecial(KeyCode As Integer)
    SePrecionoF2EnDx (KeyCode)
End Sub
Private Sub ucDiagnosticosMortalidad_SePresionoTeclaEspecial(KeyCode As Integer)
    SePrecionoF2EnDx (KeyCode)
End Sub


Private Sub ucNacimientoDetalle1_SePresionoTeclaEspecial(KeyCode As Integer)
    Select Case KeyCode
    Case 1000  'Se pulso boton AGREGAR
        Dim oEdad As Edad
        oEdad = sighEntidades.CalcularEdad(ucNacimientoDetalle1.FechaNacimiento, _
                         CDate(Format(ml_ldFechaIngreso, sighEntidades.DevuelveFechaSoloFormato_DMY) & " " & ml_lcHoraIngreso))
        Me.ucDiagnosticoNacimiento.EdadPaciente = sighEntidades.EdadEnDias(oEdad)
        Me.ucDiagnosticoNacimiento.SexoPaciente = ucNacimientoDetalle1.idTipoSexo
    End Select
End Sub



Sub CambioFechaNacimiento(sFechaNacimiento As String, sHoraNacimiento As String)
    On Error Resume Next
    Dim oEdad As Edad
    oEdad = sighEntidades.CalcularEdad(CDate(sFechaNacimiento & " " & sHoraNacimiento), CDate(Format(ml_ldFechaIngreso, sighEntidades.DevuelveFechaSoloFormato_DMY) & " " & ml_lcHoraIngreso))
    Me.ucDiagnosticoComplicaciones.EdadPaciente = EdadEnDias(oEdad)
    Me.ucDiagnosticoNacimiento.EdadPaciente = EdadEnDias(oEdad)
    Me.ucDiagnosticosEgreso.EdadPaciente = EdadEnDias(oEdad)
    Me.ucDiagnosticosMortalidad.EdadPaciente = EdadEnDias(oEdad)
    
End Sub
Sub LimpiarVariablesDeMemoria()

End Sub

Function CalculaEstanciaParaPacienteConAltaMedica(oDOAtencion As DOAtencion) As Boolean
        Dim lnDiasEstancia As Integer: Dim lnHorasEstancia As Integer
        Dim lcCodServicio As String: Dim lcHoraEstanciaMax  As String
        Dim lbEliminaConsultaEmerg As Boolean, lnIdServicio As Long
        Dim lcCodigoNombre As String, lnPrecioUnitario As Double
        Dim lnIdTipoFinanciamiento As Long, lnIdProducto As Long
        Dim lnTotalDiasEstancia As Long, lnTotalPagarEstancia As Double
        Dim oBuscaDiasPaciente As New SIGHDatos.Parametros
        Dim oRsTmp As New Recordset
        Dim oDoCatalogoServicioHosp As New DOFinanciamientoCatalogoServ
        Dim oGenerarRecordsetProductos As New SighFacturacion.dllFactUcEstadoCuenta
        Dim oConexion As New Connection
        oConexion.Open sighEntidades.CadenaConexion
        oConexion.CursorLocation = adUseClient
        If sighEntidades.esfecha(oDOAtencion.FechaEgreso, "DD/MM/AAAA") Then
            lcHoraEstanciaMax = lcBuscaParametro.SeleccionaFilaParametro(201)
            'Dias de Estancia
            lnDiasEstancia = oBuscaDiasPaciente.DiasDelPacienteEnHospitalizacionEmergencia(oDOAtencion.FechaIngreso, oDOAtencion.HoraIngreso, oDOAtencion.FechaEgreso, oDOAtencion.HoraEgreso, lcHoraEstanciaMax)
    
            'Horas de Estancia
            lnHorasEstancia = sighEntidades.HorasDelPacienteEnHospitalizacionEmergencia(oDOAtencion.FechaIngreso, oDOAtencion.HoraIngreso, oDOAtencion.FechaEgreso, oDOAtencion.HoraEgreso)
            
            'Codigo Servicio
            If oDOAtencion.idTipoServicio = sghHospitalizacion Then
               lnIdServicio = Val(wxParametro202)
            ElseIf lnHorasEstancia < 12 Then   'Emergencia Menor a 12 horas
               lnIdServicio = Val(wxParametro203)
            ElseIf lnHorasEstancia <= 24 Then  'Emergencia Entre 12 y 24 horas
               lnIdServicio = Val(wxParametro204)
            Else                               'Emergencia >24 horas
               lnIdServicio = Val(wxParametro204)
            End If
            oGenerarRecordsetProductos.GenerarRecordsetProductos oRsEstancia
            If lnIdServicio > 0 Then
                If oDOAtencion.idTipoServicio = sghHospitalizacion Then
                     mo_AdminAdmision.GeneraEstanciaPorCadaServicioHospitalizado oDOAtencion.idCuentaAtencion, oDOAtencion.FechaEgreso, oDOAtencion.HoraEgreso, oRsEstancia, lnTotalPagarEstancia, lnTotalDiasEstancia, oConexion
                     With oRsTmp
                        .Fields.Append "IdProducto", adInteger
                        .Fields.Append "CantidadEstancia", adInteger
                        .Fields.Append "PrecioEstancia", adCurrency
                        .CursorType = adOpenDynamic
                        .LockType = adLockOptimistic
                        .Open
                     End With
                     If oRsEstancia.RecordCount > 0 Then
                        oRsEstancia.Sort = "idProducto"
                        oRsEstancia.MoveFirst
                        Do While Not oRsEstancia.EOF
                           lnIdProducto = oRsEstancia.Fields!idProducto
                           lnPrecioUnitario = oRsEstancia.Fields!PrecioEstancia
                           lnDiasEstancia = 0
                           Do While Not oRsEstancia.EOF And lnIdProducto = oRsEstancia.Fields!idProducto
                                lnDiasEstancia = lnDiasEstancia + oRsEstancia.Fields!CantidadEstancia
                                oRsEstancia.MoveNext
                                If oRsEstancia.EOF Then
                                   Exit Do
                                End If
                           Loop
                           oRsTmp.AddNew
                           oRsTmp.Fields!idProducto = lnIdProducto
                           oRsTmp.Fields!CantidadEstancia = lnDiasEstancia
                           oRsTmp.Fields!PrecioEstancia = lnPrecioUnitario
                           oRsTmp.Update
                        Loop
                        oRsEstancia.Close
                        Set oRsEstancia = oRsTmp
                     End If
                Else
                    '********cabecera/detalle
                     lnPrecioUnitario = 0
                     lnIdTipoFinanciamiento = oDOAtencion.IdFormaPago
                     oDoCatalogoServicioHosp.PrecioUnitario = 0
                     Set oDoCatalogoServicioHosp = mo_AdminFacturacion.CatalogoServiciosHospSeleccionarPorId(lnIdServicio, lnIdTipoFinanciamiento)
                     If oDoCatalogoServicioHosp.PrecioUnitario = 0 And oDoCatalogoServicioHosp.SeUsaSinPrecio = False Then
                        lcCodigoNombre = mo_AdminServiciosComunes.DevuelveNombreMedicamentoOServicioSegunId(lnIdServicio, sghServicio)
                        MsgBox "Tiene problemas con el ID SERVICIO: " & lcCodigoNombre & Chr(13) & "para el Producto/Plan: " & oDOAtencion.IdFormaPago & Chr(13) & "...consulte al ADMINISTRADOR DEL SISTEMA....", vbInformation, "Error"
                        Exit Function
                     End If
                     lnPrecioUnitario = oDoCatalogoServicioHosp.PrecioUnitario
                     oRsEstancia.AddNew
                     oRsEstancia.Fields!idProducto = lnIdServicio
                     oRsEstancia.Fields!CantidadEstancia = lnDiasEstancia
                     oRsEstancia.Fields!PrecioEstancia = lnPrecioUnitario
                     oRsEstancia.Update
                End If
            End If
        End If
        CalculaEstanciaParaPacienteConAltaMedica = True
        Set oRsTmp = Nothing
        Set oDoCatalogoServicioHosp = Nothing
        Set oGenerarRecordsetProductos = Nothing
        oConexion.Close
        Set oConexion = Nothing
End Function

Sub InicilizarParametros()
    wxParametro202 = lcBuscaParametro.SeleccionaFilaParametro(202)
    wxParametro203 = lcBuscaParametro.SeleccionaFilaParametro(203)
    wxParametro204 = lcBuscaParametro.SeleccionaFilaParametro(204)
    wxParametro210 = lcBuscaParametro.SeleccionaFilaParametro(210)
    wxParametro212 = lcBuscaParametro.SeleccionaFilaParametro(212)
    wxParametro215 = lcBuscaParametro.SeleccionaFilaParametro(215)
    wxParametro216 = lcBuscaParametro.SeleccionaFilaParametro(216)
    wxParametro231 = lcBuscaParametro.SeleccionaFilaParametro(231)
    wxParametro232 = lcBuscaParametro.SeleccionaFilaParametro(232)
    wxParametro233 = lcBuscaParametro.SeleccionaFilaParametro(233)
    wxParametro237 = lcBuscaParametro.SeleccionaFilaParametro(237)
    wxParametro259 = lcBuscaParametro.SeleccionaFilaParametro(259)
    wxParametro290 = lcBuscaParametro.SeleccionaFilaParametro(290)
    wxParametro291 = lcBuscaParametro.SeleccionaFilaParametro(291)
    wxParametro292 = lcBuscaParametro.SeleccionaFilaParametro(292)
    wxParametro296 = lcBuscaParametro.SeleccionaFilaParametro(296)
    wxParametro302 = lcBuscaParametro.SeleccionaFilaParametro(302)
    wxParametro306 = lcBuscaParametro.SeleccionaFilaParametro(306)
    wxParametro312 = lcBuscaParametro.SeleccionaFilaParametro(312)
    wxParametro316 = lcBuscaParametro.SeleccionaFilaParametro(316): wxParametro316 = IIf(IsNull(wxParametro316), "", wxParametro316)
    wxParametro317 = Trim(lcBuscaParametro.SeleccionaFilaParametro(317)): wxParametro317 = IIf(IsNull(wxParametro317), "", wxParametro317)
    wxParametro322 = lcBuscaParametro.SeleccionaFilaParametro(322)
    wxParametro323 = lcBuscaParametro.SeleccionaFilaParametro(323)
    wxParametro324 = lcBuscaParametro.SeleccionaFilaParametro(324)
    wxParametro358 = lcBuscaParametro.SeleccionaFilaParametro(358)
    wxParametro359 = lcBuscaParametro.SeleccionaFilaParametro(359)
    wxParametroSIS = lcBuscaParametro.SeleccionaFilaParametro(sghBaseDatosExterna.sghSis)
    ldFechaActualServidor = lcBuscaParametro.RetornaFechaServidorSQL
    wxParametroJAMO = lcBuscaParametro.SeleccionaFilaParametro(sghBaseDatosExterna.sghJamo)
End Sub
Sub HaceVisibleOnoBotonFUA()
    If wxParametro302 = "S" Then
        btnImprimeFichaSIS.Visible = False
        If ml_IdFuenteFinanciamiento = sghFuenteFinanciamiento.sghFFSIS And ServicioUsaFua(CLng(Me.txtIdServicioEgreso.Tag)) Then
           btnImprimeFichaSIS.Visible = True
           Dim lcSexo As String, ml_edad_En_YYYYMMDD As String
           ml_edad_En_YYYYMMDD = sighEntidades.EdadActualEnFormatoYYYYMMDD(mo_Pacientes.FechaNacimiento, _
                                    CDate(Format(ml_ldFechaIngreso, sighEntidades.DevuelveFechaSoloFormato_DMY) & " " & ml_lcHoraIngreso))
           lcSexo = IIf(mo_Pacientes.idTipoSexo = 1, "M", "F")
        End If
        
        If mo_cmbIdDestinoAtencion.BoundText <> "" And ml_IdFuenteFinanciamiento = sghFuenteFinanciamiento.sghFFSIS Then
          If mo_cmbIdDestinoAtencion.BoundText = 11 Or mo_cmbIdDestinoAtencion.BoundText = 21 Then
            btnImprimeFichaSIS.Enabled = False
            btnImprimeFichaSIS.Visible = False
          Else
            btnImprimeFichaSIS.Enabled = True
            btnImprimeFichaSIS.Visible = True
          End If
       End If
    End If
End Sub

'mgaray09
Private Function setListItemAControlDiagnosticos(IdListBarItem As Long)
    ucDiagnosticosEgreso.IdListBarItem = IdListBarItem
    ucDiagnosticoComplicaciones.IdListBarItem = IdListBarItem
    ucDiagnosticoNacimiento.IdListBarItem = IdListBarItem
    ucDiagnosticosMortalidad.IdListBarItem = IdListBarItem
End Function
'mgaray201410e
Private Function ServicioImprimeFUAAdmision(IdServicio As Long) As Boolean
On Error GoTo miError
    Dim oDOServicio As New doServicio
    Dim returnValue As Boolean
    Dim oDOCama As New DOCama
    Dim oConexion As New Connection
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    returnValue = False
    
    Set oDOServicio = mo_AdminSErviciosHosp.ServiciosSeleccionarPorId(IdServicio, oConexion)
    If Not oDOServicio Is Nothing Then
        If oDOServicio.UsaGalenHos = True Then
            returnValue = True
        End If
    End If
    
    ServicioImprimeFUAAdmision = returnValue
    oConexion.Close
    Set oConexion = Nothing
miError:
    If Err Then
        MsgBox Err.Number & ". " & Err.Description, vbCritical, "Egreso"
    End If
    
End Function

Private Function ServicioUsaFua(IdServicio As Long) As Boolean
On Error GoTo miError
    Dim oDOServicio As New doServicio
    Dim returnValue As Boolean
    Dim oDOCama As New DOCama
    Dim oConexion As New Connection
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    returnValue = False
    
    Set oDOServicio = mo_AdminSErviciosHosp.ServiciosSeleccionarPorId(IdServicio, oConexion)
    If Not oDOServicio Is Nothing Then
        If oDOServicio.UsaFUA = True Then
            returnValue = True
        End If
    End If
    
    ServicioUsaFua = returnValue
    oConexion.Close
    Set oConexion = Nothing
miError:
    If Err Then
        MsgBox Err.Number & ". " & Err.Description, vbCritical, "Egreso"
    End If
    
End Function
'Function ModificarDatos1() As Boolean
'          ModificarDatos1 = oDatosAltaMedica.AltaMedicaDatosAdicionalesAgregar(txtcuenta.Text, txtpronostico.Text, txtratamiento.Text)
'End Function


