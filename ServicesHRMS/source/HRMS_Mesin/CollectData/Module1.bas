Attribute VB_Name = "modPublic"
Public Const CountIP As Integer = 50
Public CountRealIP As Integer
Type setIP
    arrIP(CountIP) As String
    arrNID(CountIP) As String
    arrPort(CountIP) As Long
    arrMode(CountIP) As Byte
    arrName(CountIP) As String
    arrOnline(CountIP) As Boolean
    arrSyncTime(CountIP) As String
End Type

Public arrData
Public strNID As String
Public strIP As String
Public strPort As String
Public strMode As String
Public strName As String
Public strSyncTime As String
Public strRow As String

Public getIP As setIP


Public dwYear As Long
Public dwMonth As Long
Public dwDay As Long
Public dwHour As Long
Public dwMinute As Long
Public dwSecond As Long
Public dwMachineNumber As Long
Public dwEnrollNumber As Long
Public dwDevice As Long
Public dwGranted As Long
Public dwMethod As Long
Public dwDoorMode As Long
Public dwFunNumber As Long
Public dwSensor As Long
Public dwLumiScore As Long

Sub Main()
Dim crackkey As String
If App.PrevInstance Then
    AppActivate App.Title
    End
End If
    
'Remove icon from system tray
NID.cbSize = Len(NID)
crackkey = GetSetting(App.Title, "Settings", "NIDCD")
If crackkey = "" Then crackkey = 0
NID.hWnd = crackkey 'frmMain.hWnd
NID.uId = vbNull
NID.uFlags = NIF_ICON Or NIF_TIP Or NIF_MESSAGE
NID.uCallBackMessage = WM_MOUSEMOVE
NID.hIcon = frmMain.Icon
NID.szTip = "KeicoHRMS" & vbNullChar
Call Shell_NotifyIcon(NIM_DELETE, NID)

NID.cbSize = Len(NID)
NID.hWnd = frmMain.hWnd
SaveSetting App.Title, "Settings", "NIDCD", frmMain.hWnd
NID.uId = vbNull
NID.uFlags = NIF_ICON Or NIF_TIP Or NIF_MESSAGE
NID.uCallBackMessage = WM_MOUSEMOVE
NID.hIcon = frmMain.Icon
NID.szTip = "KeicoHRMS" & vbNullChar
Shell_NotifyIcon NIM_ADD, NID
frmMain.Show
End Sub
