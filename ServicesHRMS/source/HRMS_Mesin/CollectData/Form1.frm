VERSION 5.00
Object = "{01C0F411-6636-491B-BD28-72277555160B}#1.0#0"; "sfc3kpc.ocx"
Begin VB.Form frmMain 
   BorderStyle     =   1  'Fixed Single
   Caption         =   "Collect Data"
   ClientHeight    =   900
   ClientLeft      =   45
   ClientTop       =   330
   ClientWidth     =   4185
   Icon            =   "Form1.frx":0000
   LinkTopic       =   "Form1"
   MaxButton       =   0   'False
   MinButton       =   0   'False
   ScaleHeight     =   900
   ScaleWidth      =   4185
   StartUpPosition =   2  'CenterScreen
   Begin VB.Timer Timer1 
      Enabled         =   0   'False
      Left            =   240
      Top             =   1920
   End
   Begin SFC3KPCLib.SFC3KPC SFC3KPC1 
      Height          =   375
      Left            =   2280
      TabIndex        =   0
      Top             =   480
      Width           =   375
      _Version        =   65536
      _ExtentX        =   661
      _ExtentY        =   661
      _StockProps     =   0
   End
   Begin VB.Label Label1 
      AutoSize        =   -1  'True
      Caption         =   "Label1"
      BeginProperty Font 
         Name            =   "MS Sans Serif"
         Size            =   12
         Charset         =   0
         Weight          =   400
         Underline       =   0   'False
         Italic          =   0   'False
         Strikethrough   =   0   'False
      EndProperty
      Height          =   300
      Left            =   120
      TabIndex        =   1
      Top             =   120
      Width           =   720
   End
End
Attribute VB_Name = "frmMain"
Attribute VB_GlobalNameSpace = False
Attribute VB_Creatable = False
Attribute VB_PredeclaredId = True
Attribute VB_Exposed = False

Private Sub Form_Activate()
Timer1.Interval = 1000
Timer1.Enabled = True
End Sub

Private Sub Form_Load()
'Timer1.Interval = 1000
'Timer1.Enabled = True
'Me.Hide
End Sub
Sub OpenKoneksiMesin()
Dim intL As Integer
Dim strRow1 As String

Dim strPathDirOnline As String

strPathDirOnline = App.Path & "\..\Status\Status.dat"
'strPathDirOnline = App.Path & "\Status\Status.dat"
'cek path dir
If (Len(Dir(strPathDirOnline))) > 0 Then Kill (strPathDirOnline)
        
For intL = 1 To CountRealIP
    Label1.Refresh
    Label1.Caption = "Connect " & CStr(getIP.arrIP(intL)) & "   " & strPathDirOnline
    DoEvents
    Call Ping(CStr(getIP.arrIP(intL)), ECHO)
    strStsPing = GetStatusCode(ECHO.Status)
    bolOnline = False
    If strStsPing = "0   [ ip success ]" Then
        'baru cek ke mesin
        If SFC3KPC1.ConnectTcpip(CLng(getIP.arrNID(intL)), getIP.arrIP(intL), CLng(getIP.arrPort(intL)), 0) Then
            getIP.arrOnline(intL) = True
            SFC3KPC1.Disconnect CLng(getIP.arrNID(intL))
        Else
            getIP.arrOnline(intL) = False
        End If
    Else
        getIP.arrOnline(intL) = False
    End If
    
    'isi ke text file
    Open strPathDirOnline For Append As #1
       strRow1 = CLng(getIP.arrNID(intL)) & "," & getIP.arrIP(intL) & "," & IIf(getIP.arrOnline(intL) = True, "Online", "Offline") & "," & Format(Now, "yyyy-mm-dd HH:mm:ss")
       Print #1, strRow1
    Close
Next
End Sub

Sub TarikData()
Dim intL As Integer
Dim strPathDirTextFile As String
Dim sMethod As String
Dim vValue As Long
Dim bRet As Boolean
Dim strPathDirTextFile_Back As String
Dim bolWrite As Boolean
Dim intCollect As Double
Dim dblMaxRecord As Double


strPathDirTextFile = App.Path & "\..\RD\" & Format(Now, "yyyymmdd") & ".dat"
'strPathDirTextFile = App.Path & "\RD\" & Format(Now, "yyyymmdd") & ".dat"
For intL = 1 To CountRealIP
    Label1.Refresh
    Label1.Caption = "Collect Data from " & CStr(getIP.arrIP(intL)) & "    " & strPathDirTextFile
    DoEvents
    
    If getIP.arrOnline(intL) = True Then 'kalau online lakukan tarik data
        If SFC3KPC1.ConnectTcpip(CLng(getIP.arrNID(intL)), getIP.arrIP(intL), CLng(getIP.arrPort(intL)), 0) Then
            If getIP.arrMode(intL) = 2 Then 'kalau 1=new, 2=all
                SFC3KPC1.StartReadGeneralLogData CLng(getIP.arrNID(intL))
                'If Len(Dir(strPathDirTextFile)) > 0 Then Kill strPathDirTextFile 'jika sudah ada file maka hapus
            End If
            
            SFC3KPC1.ReadGeneralLogData CLng(getIP.arrNID(intL))
            While SFC3KPC1.GetGeneralLogData(CLng(getIP.arrNID(intL)), dwEnrollNumber, dwGranted, dwMethod, dwDoorMode, dwFunNumber, dwSensor, dwYear, dwMonth, dwDay, dwHour, dwMinute, dwSecond)
                If dwEnrollNumber <> -1 Then
                   'metode absen
                   sMethod = ""
                   Select Case (dwMethod And (GLOG_BY_ID Or GLOG_BY_CD Or GLOG_BY_FP))
                        Case 0:  sMethod = "by CD2"
                        Case 1:  sMethod = "by ID"
                        Case 2:  sMethod = "by CD"
                        Case 3:  sMethod = "by ID&CD"
                        Case 4:  sMethod = "by FP"
                        Case 5:  sMethod = "by ID&FP"
                        Case 6:  sMethod = "by CD&FP"
                        Case 7:  sMethod = "by ID&CD&FP"
                   End Select
                   If (dwMethod And GLOG_BY_LIMITTIME) = GLOG_BY_LIMITTIME Then dwMethod = 8 ' sMethod = sMethod + " [LT]"
                   If (dwMethod And GLOG_BY_ANTIPASS) = GLOG_BY_ANTIPASS Then dwMethod = 9 'sMethod = sMethod + " [AP]"
                   If (dwMethod And GLOG_BY_TIMEZONE) = GLOG_BY_TIMEZONE Then dwMethod = 10 'sMethod = sMethod + " [TZ]"
                   If (dwMethod And GLOG_BY_TIMEZONE) = GLOG_BY_AREA Then dwMethod = 11 'sMethod = sMethod + " [AR]"
                    
                   If dwGranted = 1 Then 'yang diambil yang granted saja
                        If dwFunNumber = 40 Then dwFunNumber = -1 'dwFunNumber=40 tanpa menekan function
                        strRow = CLng(getIP.arrNID(intL)) & "," & dwEnrollNumber & "," & dwFunNumber & "," & Format(dwYear & "-" & dwMonth & "-" & dwDay, "yyyy-mm-dd") & "," & _
                        "" & Format(dwHour & ":" & dwMinute & ":" & dwSecond, "hh:mm:ss") & "," & dwMethod
                        
                         'cek di text file ada gak
                        bolWrite = False
                        If Len(Dir(strPathDirTextFile)) > 0 Then
                             Label1.Refresh
                             Label1.Caption = "Cek From text file " & getIP.arrNID(intL) & " " & getIP.arrNID(intL)
                             If CekTextFile(strPathDirTextFile, strRow) Then bolWrite = True
                        End If
                   End If
                   
                   'kalau tidak ada di text file simpan deh ke text file
                   If Not (bolWrite) Then
                        Open strPathDirTextFile For Append As #1
                             Print #1, strRow
                             Label1.Refresh
                             Label1.Caption = "Save To text file " & getIP.arrNID(intL) & " " & getIP.arrNID(intL)
                        Close
                   End If
                   
    
                   'simpan deh ke text file
'                   Open strPathDirTextFile For Append As #1
'                        'If dwGranted = 1 Then 'yang diambil yang granted saja
'                            If dwFunNumber = 40 Then dwFunNumber = -1 'dwFunNumber=40 tanpa menekan function
'                            strRow = CLng(getIP.arrNID(intL)) & "," & dwEnrollNumber & "," & dwFunNumber & "," & Format(dwYear & "-" & dwMonth & "-" & dwDay, "yyyy-mm-dd") & "," & _
'                            "" & Format(dwHour & ":" & dwMinute & ":" & dwSecond, "hh:mm:ss") & "," & dwMethod
'
'                            Print #1, strRow
'
'                            Label1.Refresh
'                            Label1.Caption = "Save Data From " & CStr(getIP.arrIP(intL)) & "    " & strRow
'                        'End If
'                   Close
                End If
            Wend
            
            'cek total glog jika melebihi maka backup lalu di hapus
            dblMaxRecord = 500
            intCollect = 0
            bRet = SFC3KPC1.GetDeviceStatus(CLng(getIP.arrNID(intL)), 7, vValue)
            If bRet = True Then
                If (vValue >= dblMaxRecord) Then
                    'backup to text file
                    strPathDirTextFile_Back = App.Path & "\..\RD\Backup_GLOG\GLOG_" & Format(CLng(getIP.arrNID(intL)), "000") & "_" & Format(Now, "ddmmyyhhnnss") & ".txt" ' Format(Now, "yyyymmdd") & ".dat"
                    'strPathDirTextFile_Back = App.Path & "\RD\Backup_GLOG\" & Format(Now, "yyyymmdd") & ".dat"
                    
                    'cek path dir
                    If (Len(Dir(strPathDirTextFile_Back))) > 0 Then Kill (strPathDirTextFile_Back)

                    SFC3KPC1.StartReadGeneralLogData (CLng(getIP.arrNID(intL)))
                    SFC3KPC1.ReadGeneralLogData (CLng(getIP.arrNID(intL)))
                    
                    While SFC3KPC1.GetGeneralLogData(CLng(getIP.arrNID(intL)), dwEnrollNumber, dwGranted, dwMethod, dwDoorMode, dwFunNumber, dwSensor, dwYear, dwMonth, dwDay, dwHour, dwMinute, dwSecond)
                        intCollect = intCollect + 1
                        'backup ke text files
                        Open strPathDirTextFile_Back For Append As #1
                            strRow = intCollect & vbTab
                            strRow = strRow & Val(dwEnrollNumber) & vbTab & vbTab & dwGranted & vbTab & dwMethod & vbTab
                            strRow = strRow & dwDoorMode & vbTab & dwFunNumber & vbTab & dwSensor & vbTab
                            strRow = strRow & Format(dwYear & "-" & dwMonth & "-" & dwDay, "yyyy-mm-dd")
                            strRow = strRow & " " & Format(dwHour & ":" & dwMinute & ":" & dwSecond, "HH:MM:SS")
                            Print #1, strRow
                        Close
                        DoEvents 'notresponding
                    Wend
                    If intCollect >= dblMaxRecord Then bRet = SFC3KPC1.EmptyGeneralLogData(CLng(getIP.arrNID(intL)))
                End If
            End If
            
            'syncronize time
            If (LCase(Left(getIP.arrSyncTime(intL), 2)) = "en") Then
                SFC3KPC1.SetDeviceTime CLng(getIP.arrNID(intL))
            End If
            
            
            
            SFC3KPC1.Disconnect CLng(getIP.arrNID(intL)) 'disconnect
        End If
    End If
Next
End Sub

Sub OpenTextFile(ByVal strPathDir As String)
Dim strLine As String
Dim intF As Integer
Dim handle As Integer
Dim intLog As Integer
Dim Temp As String
Dim strData As String


Label1.Refresh
Label1.Caption = "Open Text File SETIP.dat"

handle = FreeFile
'reset
For intF = 1 To CountIP
    getIP.arrIP(intF) = ""
    getIP.arrNID(intF) = ""
    getIP.arrMode(intF) = 0
    getIP.arrPort(intF) = 5005
    getIP.arrName(intF) = ""
    getIP.arrOnline(intF) = False
    getIP.arrSyncTime(intF) = "Dis"
Next
intF = 0
CountRealIP = 0


Open strPathDir For Input As #handle
    Do While Not EOF(1)
        Line Input #1, strLine
    Loop
Close

strData = ""
For intLog = 1 To Len(strLine)
    Temp = Mid(strLine, intLog, 1)
    strData = strData & Temp
    If (AscB(Temp) = 10) Or (intLog = Len(strLine)) Then
        intF = intF + 1
        arrData = Split(strData, ",")
        AnalyzeData (True)
        
        getIP.arrIP(intF) = strIP
        getIP.arrNID(intF) = strNID
        getIP.arrMode(intF) = CByte(strMode)
        getIP.arrPort(intF) = strPort
        getIP.arrName(intF) = strName
        getIP.arrSyncTime(intF) = strSyncTime
        
        
        CountRealIP = CountRealIP + 1
        strData = ""
    End If
Next
End Sub
Function CekTextFile(ByVal strPathDir1 As String, strData As String) As Boolean
Dim strLine As String
Dim handle1 As Integer

CekTextFile = False
Open strPathDir1 For Input As #1
    Do While Not EOF(1)
        Line Input #1, strLine
        If (strLine = strData) Then
            CekTextFile = True
            Close
            Exit Function
        End If
    Loop
Close
End Function
Private Sub Timer1_Timer()
    Timer1.Enabled = False
    
    OpenTextFile (App.Path & "\Setip.dat")
    OpenKoneksiMesin
    TarikData
    
    Label1.Refresh
    Label1.Caption = "Check Services ServicesHRMSTerminal"
    
    CheckFileRunHRMS ("ServicesHRMSTerminal.exe")
    
    Timer1.Interval = 10000
    Timer1.Enabled = True
End Sub
