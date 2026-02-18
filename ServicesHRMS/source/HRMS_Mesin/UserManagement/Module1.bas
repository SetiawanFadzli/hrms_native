Attribute VB_Name = "modPublic"
Public Const CountIP As Integer = 50
Public CountRealIP As Integer
Public arrData
Public strNID As String
Public strIP As String
Public strEMPID As String
Public strCommand As String
Public strText_1 As String
Public strText_2 As String
Public strText_3 As String
Public strText_4 As String
Public strText_5 As String
Public strText_6 As String
Public strText_7 As String
Public strText_8 As String

Public strText_9 As String
Public strText_10 As String
Public strText_11 As String
Public strText_12 As String
Public strText_13 As String
Public strText_14 As String
Public strText_15 As String
Public strText_16 As String
Public strText_17 As String

Public strRow As String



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

If App.PrevInstance Then
    AppActivate App.Title
    End
End If
    
'Remove icon from system tray
NID.cbSize = Len(NID)
crackkey = GetSetting(App.Title, "Settings", "NIDUM")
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
SaveSetting App.Title, "Settings", "NIDUM", frmMain.hWnd
NID.uId = vbNull
NID.uFlags = NIF_ICON Or NIF_TIP Or NIF_MESSAGE
NID.uCallBackMessage = WM_MOUSEMOVE
NID.hIcon = frmMain.Icon
NID.szTip = "KeicoHRMS" & vbNullChar
Shell_NotifyIcon NIM_ADD, NID

End Sub
Public Function Enkrip(ByVal strFlag As String) As String


End Function
Public Function Decript(ByVal strFlag As String) As String

End Function


