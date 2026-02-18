Attribute VB_Name = "Module2"
Option Explicit

'**************************************************
'* NT Service module                              *
'* © 2000-2001 Sergey Merzlikin                   *
'* http://smsoft@chat.ru                          *
'* e-mail: smsoft@chat.ru                         *
'**************************************************

Private Declare Function CreateThread Lib "kernel32" (ByVal lpThreadAttributes As Long, ByVal dwStackSize As Long, ByVal lpStartAddress As Long, ByVal lpParameter As Long, ByVal dwCreationFlags As Long, lpThreadId As Long) As Long

Private ServiceStatus As SERVICE_STATUS
Private hServiceStatus As Long

' The FncPtr function returns function pointer.
Function FncPtr(ByVal fnp As Long) As Long
    FncPtr = fnp
End Function

' The StartAsService function creates Service Dispatcher thread.
Public Function StartAsService() As Long
    Dim ThreadId As Long
    StartAsService = CreateThread(0&, 0&, AddressOf ServiceThread, 0&, 0&, ThreadId)
End Function

' The ServiceThread sub starts the service.
' This sub returns control only after service termination.
Private Sub ServiceThread(ByVal dummy As Long)
    Dim ServiceTableEntry As SERVICE_TABLE
    ServiceTableEntry.lpServiceName = ServiceNamePtr
    ServiceTableEntry.lpServiceProc = FncPtr(AddressOf ServiceMain)
    StartServiceCtrlDispatcher ServiceTableEntry
End Sub

' The ServiceMain sub - main service sub.
' It initializes service,
' sets event hStartEvent, and waits hStopEvent event.
' When hStopEvent fires, this sub exits and service stops.
Private Sub ServiceMain(ByVal dwArgc As Long, ByVal lpszArgv As Long)
    ServiceStatus.dwServiceType = SERVICE_WIN32_OWN_PROCESS
    ServiceStatus.dwControlsAccepted = SERVICE_ACCEPT_STOP _
                                    Or SERVICE_ACCEPT_SHUTDOWN
    ServiceStatus.dwWin32ExitCode = 0&
    ServiceStatus.dwServiceSpecificExitCode = 0&
    ServiceStatus.dwCheckPoint = 0&
    ServiceStatus.dwWaitHint = 0&
    hServiceStatus = RegisterServiceCtrlHandler(Service_Name, _
                           AddressOf Handler)
    SetServiceState SERVICE_START_PENDING
    ' Set hStartEvent. It unlocks main application thread
    ' which allows to do some work in it
    SetEvent hStartEvent
    ' Wait until hStopEvent fires
    WaitForSingleObject hStopEvent, INFINITE
End Sub
   
' The Handler sub processes commands from Service Dispatcher.
' It sets event hStopEvent when processes command
' SERVICE_CONTROL_STOP or SERVICE_CONTROL_SHUTDOWN.
Private Sub Handler(ByVal fdwControl As Long)
    Select Case fdwControl
        Case SERVICE_CONTROL_SHUTDOWN, SERVICE_CONTROL_STOP
            SetServiceState SERVICE_STOP_PENDING
            SetEvent hStopPendingEvent
        Case Else
            SetServiceState
    End Select
End Sub

' The SetServiceState sub changes service state.
' If parameter omitted, it confirms previous state.
Public Sub SetServiceState(Optional ByVal NewState As SERVICE_STATE = 0&)
    If NewState <> 0& Then ServiceStatus.dwCurrentState = NewState
    SetServiceStatus hServiceStatus, ServiceStatus
End Sub

Function Enkripsi(ByVal strIN As Variant) As String
 Dim i As Integer
 Dim lngLen As Long
 Dim strTmp As String
 
 strTmp = vbNullString
 'mendapatkan panjang string
 lngLen = Len(Trim$(strIN))
 i = 1
 Do While i <= lngLen
   'enkripsi per karakter
   strTmp = CStr(strTmp) & Chr$((Asc(Mid(Trim(strIN), i, 1)) + 20) - 50)
    i = i + 1
 Loop
 
 Enkripsi = strTmp
End Function
Function Deskripsi(ByVal strIN As Variant) As String
 Dim i As Integer
 Dim lngLen As Long
 Dim strTmp As String
 
 strTmp = vbNullString
 
 'mendapatkan panjang string
 lngLen = Len(Trim$(strIN))
 i = 1
 Do While i <= lngLen
   'enkripsi per karakter
   strTmp = CStr(strTmp) & Chr$((Asc(Mid(Trim(strIN), i, 1)) - 20) + 50)
    i = i + 1
 Loop
 
 Deskripsi = strTmp
 
End Function
Function cekSignInServer(ByVal strS As String) As String
Dim intCnt As Integer
Dim a As String
Dim strD As String
Dim strTemp As String
Dim intI As Integer
Dim intP As Integer
Dim bolData As Boolean


intI = 0
strTemp = ""
For intCnt = 1 To Len(strS)
 intI = intCnt
 a = Mid(strS, intCnt, 1)
 If a = ";" Then Exit For
 strD = strD & a
Next
strTemp = strD & ";"
intI = intI + 1

intP = 0
strD = ""
bolData = False
cekSignInServer = ""
For intCnt = intI To Len(strS)
 intP = intCnt
 a = Mid(strS, intCnt, 1)
 strD = strD & a
 If a = "=" And bolData = False Then strTemp = strTemp & "" & strD: bolData = True: strD = ""
 If a = ";" And bolData = True Then strTemp = strTemp & "" & Deskripsi(Left(strD, Len(strD) - 1)) & ";": bolData = False: strD = ""
 If Right(strTemp, 9) = "Password=" Then Exit For
 Debug.Print strTemp
Next

'password
intP = intP + 1
a = ""
strD = ""
For intCnt = intP To Len(strS)
 a = Mid(strS, intCnt, 1)
 strD = strD & a
 If intCnt = Len(strS) Then strTemp = strTemp & Deskripsi(strD)
Next

cekSignInServer = strTemp
End Function
