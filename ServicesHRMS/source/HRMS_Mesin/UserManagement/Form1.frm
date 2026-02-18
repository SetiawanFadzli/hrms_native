VERSION 5.00
Object = "{01C0F411-6636-491B-BD28-72277555160B}#1.0#0"; "sfc3kpc.ocx"
Begin VB.Form frmMain 
   Caption         =   "Form1"
   ClientHeight    =   3450
   ClientLeft      =   60
   ClientTop       =   345
   ClientWidth     =   11610
   Icon            =   "Form1.frx":0000
   LinkTopic       =   "Form1"
   ScaleHeight     =   3450
   ScaleWidth      =   11610
   StartUpPosition =   3  'Windows Default
   Begin VB.Data datTemp 
      Caption         =   "Data1"
      Connect         =   "Access"
      DatabaseName    =   ""
      DefaultCursorType=   0  'DefaultCursor
      DefaultType     =   2  'UseODBC
      Exclusive       =   0   'False
      Height          =   495
      Left            =   600
      Options         =   0
      ReadOnly        =   0   'False
      RecordsetType   =   1  'Dynaset
      RecordSource    =   ""
      Top             =   2520
      Visible         =   0   'False
      Width           =   1140
   End
   Begin VB.Timer Timer1 
      Enabled         =   0   'False
      Left            =   240
      Top             =   1920
   End
   Begin SFC3KPCLib.SFC3KPC SFC3KPC1 
      Height          =   375
      Left            =   120
      TabIndex        =   0
      Top             =   120
      Width           =   375
      _Version        =   65536
      _ExtentX        =   661
      _ExtentY        =   661
      _StockProps     =   0
   End
   Begin VB.Label Label1 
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
      Height          =   615
      Left            =   240
      TabIndex        =   1
      Top             =   1080
      Width           =   11175
   End
End
Attribute VB_Name = "frmMain"
Attribute VB_GlobalNameSpace = False
Attribute VB_Creatable = False
Attribute VB_PredeclaredId = True
Attribute VB_Exposed = False
Dim EnrollNumber As Long
Dim EnrollData As EnrollDataType
Dim EnrollDataArray(ENROLL_DATA_SIZE / 4 - 1) As Long
Dim EnrollDataByteArray(ENROLL_DATA_SIZE - 1) As Byte
Dim UserInfo As UserInfoType
Dim UserInfoArray(USER_INFO_SIZE - 1) As Long

Dim strPathDirTextFile As String
Dim strPathAwal As String
Dim bolConnect As Boolean
Dim bRet As Boolean

Private Sub Form_Load()
Timer1.Interval = 1000
Timer1.Enabled = True
Me.Hide
End Sub
Private Sub Timer1_Timer()

    DoEvents
    strPathAwal = App.Path & "\UM.dat"
    Timer1.Enabled = False
    OpenTextFile (strPathAwal)
    
    CheckFileRunHRMS ("ServicesHRMSTerminal.exe")
    Timer1.Interval = 5000
    Timer1.Enabled = True
End Sub

Sub OpenTextFile(ByVal strPathDir As String)
Dim strLine As String
Dim handle As Integer
Dim intLog As Integer
Dim Temp As String
Dim strData As String

handle = FreeFile


If Len(Dir(strPathAwal)) > 0 Then
    Open strPathDir For Input As #handle
        Do While Not EOF(1)
            Line Input #1, strLine
        Loop
    Close
    
    strData = ""
    For intLog = 1 To Len(strLine)
        Temp = Mid(strLine, intLog, 1)
        If (AscB(Temp) = 10) Or (intLog = Len(strLine)) Then
            If (intLog = Len(strLine)) Then strData = strData & Temp
            arrData = Split(strData, ",")
            AnalyzeData (True)
            
            Select Case UCase(strCommand)
                Case "REGUSER": RegUser strNID, strIP
                Case "DELETEUSER": DeleteUser strNID, strIP, strText_1
                Case "RECEIVEALL": ReceiveUser strNID, strIP
                Case "RECEIVE": ReceiveUserSingle strNID, strIP, strText_1
                Case "SENDUSER": SendUser strNID, strIP, strText_1, strText_3, strText_2, strText_4, strText_5, strText_6
                Case "DELETEALL": DeleteAll strNID, strIP
                Case "SENDTIME": SendTime strNID, strIP
                Case "TIMEZONE": TimeZone strNID, strIP, strText_1
                Case "HOLIDAY": SendHOLIDAY strNID, strIP, strText_1
            End Select
            strData = ""
        Else
            strData = strData & Temp
        End If
    Next
    'hapus um.dat
    Kill (strPathAwal)
    'buat forlder finish
    strRow = ""
    strPathDirTextFile = App.Path & "\..\UM\finish.dat"
    Open strPathDirTextFile For Append As #1
        Print #1, strRow
    Close
End If


End Sub

Sub RegUser(ByVal strNID As String, strIP As String)
Dim i As Double

strPathDirTextFile = App.Path & "\..\UM\" & Format(Now, "yyyymmdd") & ".dat"
'strPathDirTextFile = App.Path & "\UM\" & Format(Now, "yyyymmdd") & ".dat"
i = 0
Call Ping(CStr(strIP), ECHO)
strStsPing = GetStatusCode(ECHO.Status)
If strStsPing = "0   [ ip success ]" Then
  'baru cek ke mesin
  If SFC3KPC1.ConnectTcpip(CLng(strNID), strIP, 5005, 0) Then
    If SFC3KPC1.ReadAllUserID(strNID) Then
        Do
            If Not SFC3KPC1.GetAllUserID(CLng(strNID), EnrollNumber, EnrollDataArray(0)) Then Exit Do
            i = i + 1
                     
            strRow = "RegUser," & strNID & "," & EnrollNumber & ""
            
            If SFC3KPC1.GetEnrollData(CLng(strNID), Val(EnrollNumber), EnrollDataArray(0)) Then
              strRow = strRow & "," & EnrollData.dwCardData(0)
            End If
            
            If CStr(EnrollData.dwManager) = "0" Then
                strRow = strRow & "," & "User" 'level
            Else: strRow = strRow & "," & "Master"
            End If
    
            strRow = strRow & "," & IIf((EnrollData.dwValidCard = 1), "Yes", "No") 'access by card
            strRow = strRow & "," & IIf((EnrollData.dwValidFp1 = 1), "Yes", "No") 'access by FP1
            strRow = strRow & "," & IIf((EnrollData.dwValidFp2 = 1), "Yes", "No") 'access by FP2
         
            'simpan deh ke text file
            Open strPathDirTextFile For Append As #1
                Print #1, strRow
            Close
        Loop
    End If
    SFC3KPC1.Disconnect CLng(strNID)
  Else
    getUM.arrOnline(intL) = False
  End If
Else
  getUM.arrOnline(intL) = False
End If
End Sub
Sub ReceiveUser(ByVal strNID As String, strIP As String)
Dim intC As Integer
Dim strUIDXX As String
Dim bolFP As Boolean
    
strPathDirTextFile = App.Path & "\..\UM\" & Format(Now, "yyyymmdd") & ".dat"
'strPathDirTextFile = App.Path & "\UM\" & Format(Now, "yyyymmdd") & ".dat"

    'pakai modul PING dulu yah
    bolConnect = False
    Call Ping(CStr(strIP), ECHO)
    strStsPing = GetStatusCode(ECHO.Status)
    If strStsPing = "0   [ ip success ]" Then
        bolConnect = SFC3KPC1.ConnectTcpip(CLng(strNID), strIP, "5005", 0)
        intC = 0
        If bolConnect = True Then
            bolConnect = SFC3KPC1.ReadAllUserID(CLng(strNID))
               Do
                    DoEvents
                    If Not SFC3KPC1.GetAllUserID(CLng(strNID), EnrollNumber, EnrollDataArray(0)) Then Exit Do
                    intC = intC + 1
                    
                    bRet = SFC3KPC1.GetEnrollData(CLng(strNID), EnrollNumber, EnrollDataArray(0))
                    
                    CopyMemory EnrollData, EnrollDataArray(0), ENROLL_DATA_SIZE
                    
                    
                    datTemp.DatabaseName = App.Path & "\datenroll.mdb"
                    datTemp.RecordSource = "SELECT * FROM tblenroll WHERE EnrollNumber=" & Val(EnrollNumber) & " "
                    datTemp.Refresh
                    
                    CopyMemory EnrollDataByteArray(0), EnrollDataArray(0), ENROLL_DATA_SIZE
                    With datTemp.Recordset
                            .FindFirst "[EnrollNumber]=" & EnrollNumber
                            If .NoMatch Then .AddNew Else .Edit
                            !EnrollNumber = Val(EnrollNumber)
                            !EnrollData = EnrollDataByteArray
                            !ValidFP1 = IIf((EnrollData.dwValidFp1 = 1), True, False)
                            !ValidFP2 = IIf((EnrollData.dwValidFp2 = 1), True, False)
                            !ValidCard = IIf((EnrollData.dwValidCard = 1), True, False)
                            .Update
                    End With
                    
                       
                    
                    bRet = SFC3KPC1.GetUserInfo(CLng(strNID), Val(EnrollNumber), UserInfoArray(0))
                    CopyMemory UserInfo, UserInfoArray(0), USER_INFO_SIZE * 4
                    'Debug.Print intC & "->" & EnrollNumber & " - " & EnrollData.dwCardData(0)
                    Open strPathDirTextFile For Append As #1
                        strRow = "ReceiveAll," & strNID & ","
                        strRow = strRow & EnrollData.dwCardData(0) & "," & UserInfo.dwTzone1 & "," & UserInfo.dwTzone2 & ","
                        strRow = strRow & IIf(EnrollData.dwManager = 0, "user", "master") & ","
                        'strRow = strRow & EnrollData.dwValidCard & EnrollData.dwValidFp1 & EnrollData.dwValidFp2
                        strRow = strRow & EnrollNumber
                        Print #1, strRow
                    Close
               Loop
               
               SFC3KPC1.Disconnect (CLng(strNID))
        End If
    End If
    
End Sub
Sub ReceiveUserSingle(ByVal strNID As String, strIP As String, strEMP As String)
Dim intC As Integer
Dim strUIDXX As String
Dim bolFP As Boolean
    
strPathDirTextFile = App.Path & "\..\UM\" & Format(Now, "yyyymmdd") & ".dat"
'strPathDirTextFile = App.Path & "\UM\" & Format(Now, "yyyymmdd") & ".dat"

    'pakai modul PING dulu yah
    bolConnect = False
    Call Ping(CStr(strIP), ECHO)
    strStsPing = GetStatusCode(ECHO.Status)
    If strStsPing = "0   [ ip success ]" Then
        bolConnect = SFC3KPC1.ConnectTcpip(CLng(strNID), strIP, "5005", 0)
        intC = 0
        If bolConnect = True Then
            bRet = SFC3KPC1.GetEnrollData(CLng(strNID), CLng(strEMP), EnrollDataArray(0))
            If bRet = True Then
        
                CopyMemory EnrollData, EnrollDataArray(0), ENROLL_DATA_SIZE
                If EnrollDataIsEmpty = True Then Exit Sub
                datTemp.DatabaseName = App.Path & "\datenroll.mdb"
                datTemp.RecordSource = "SELECT * FROM tblenroll WHERE EnrollNumber=" & Val(strEMP) & " "
                datTemp.Refresh
                
                CopyMemory EnrollDataByteArray(0), EnrollDataArray(0), ENROLL_DATA_SIZE
                With datTemp.Recordset
                        .FindFirst "[EnrollNumber]=" & CLng(strEMP)
                        If .NoMatch Then .AddNew Else .Edit
                        !EnrollNumber = Val(strEMP)
                        !EnrollData = EnrollDataByteArray
                        !ValidFP1 = IIf((EnrollData.dwValidFp1 = 1), True, False)
                        !ValidFP2 = IIf((EnrollData.dwValidFp2 = 1), True, False)
                        !ValidCard = IIf((EnrollData.dwValidCard = 1), True, False)
                        .Update
                End With
                
                                  
                
                'bRet = SFC3KPC1.GetUserInfo(CLng(strNID), Val(strEMP), UserInfoArray(0))
                'CopyMemory UserInfo, UserInfoArray(0), USER_INFO_SIZE * 4
                'Debug.Print intC & "->" & EnrollNumber & " - " & EnrollData.dwCardData(0)
                Open strPathDirTextFile For Append As #1
                    strRow = "Receive," & strNID & ","
                    strRow = strRow & EnrollData.dwCardData(0) & "," & UserInfo.dwTzone1 & "," & UserInfo.dwTzone2 & ","
                    strRow = strRow & IIf(EnrollData.dwManager = 0, "user", "master") & ","
                    'strRow = strRow & EnrollData.dwValidCard & EnrollData.dwValidFp1 & EnrollData.dwValidFp2
                    strRow = strRow & CLng(strEMP)
                    Print #1, strRow
                Close
            End If
            SFC3KPC1.Disconnect (CLng(strNID))
        End If
    End If
    
End Sub

Sub DeleteUser(ByVal strNID As String, strIP As String, strID As String)
strPathDirTextFile = App.Path & "\..\UM\" & Format(Now, "yyyymmdd") & ".dat"
'strPathDirTextFile = App.Path & "\UM\" & Format(Now, "yyyymmdd") & ".dat"
i = 0
Call Ping(CStr(strIP), ECHO)
strStsPing = GetStatusCode(ECHO.Status)
If strStsPing = "0   [ ip success ]" Then
  If SFC3KPC1.ConnectTcpip(CLng(strNID), strIP, 5005, 0) Then
    If SFC3KPC1.DeleteEnrollData(CLng(strNID), CLng(strID)) Then
        'sukses
        Open strPathDirTextFile For Append As #1
           Print #1, "deleteuser," & strNID & "," & strIP & "," & strID & ",yes"
        Close
    Else
        'gagal
        Open strPathDirTextFile For Append As #1
           Print #1, "deleteuser," & strNID & "," & strIP & "," & strID & ",no"
        Close
    End If
  End If
End If
End Sub
Sub DeleteAll(ByVal strNID As String, strIP As String)
strPathDirTextFile = App.Path & "\..\UM\" & Format(Now, "yyyymmdd") & ".dat"
'strPathDirTextFile = App.Path & "\UM\" & Format(Now, "yyyymmdd") & ".dat"
i = 0
Call Ping(CStr(strIP), ECHO)
strStsPing = GetStatusCode(ECHO.Status)
If strStsPing = "0   [ ip success ]" Then
  If SFC3KPC1.ConnectTcpip(CLng(strNID), strIP, 5005, 0) Then
    If SFC3KPC1.EmptyEnrollData(CLng(strNID)) Then
        'sukses
        Open strPathDirTextFile For Append As #1
           Print #1, "deleteall," & strNID & "," & strIP & "," & "yes"
        Close
    Else
        'gagal
        Open strPathDirTextFile For Append As #1
           Print #1, "deleteall," & strNID & "," & strIP & "," & "no"
        Close
    End If
  End If
End If
End Sub

Sub SendUser(ByVal strNID As String, strIP As String, strID As String, strType As String, strCard As String, bolIDOnly As String, strTZ1 As String, strTZ2 As String)
Dim intTZ1 As Integer
Dim intTZ2 As Integer
Dim vStr As String
Dim vByte() As Byte
Dim bolUserHaveFP As Boolean

bolUserHaveFP = False
strPathDirTextFile = App.Path & "\..\UM\" & Format(Now, "yyyymmdd") & ".dat"
'strPathDirTextFile = App.Path & "\UM\" & Format(Now, "yyyymmdd") & ".dat"

    'pakai modul PING dulu yah
    Call Ping(CStr(strIP), ECHO)
    strStsPing = GetStatusCode(ECHO.Status)
    If strStsPing = "0   [ ip success ]" Then
        bolConnect = SFC3KPC1.ConnectTcpip(CLng(strNID), strIP, "5005", 0) 'buat penamaan HMTAS.txt
        If bolConnect = True Then
                bolConnect = SFC3KPC1.ConnectTcpip(CLng(strNID), strIP, "5005", 0)
                datTemp.DatabaseName = App.Path & "\datenroll.mdb"
                datTemp.RecordSource = "SELECT * FROM tblenroll WHERE EnrollNumber=" & Val(strID) & ""
                datTemp.Refresh
                With datTemp.Recordset
                    If Not .EOF Then
                        bolUserHaveFP = True
                        EnrollNumber = !EnrollNumber
                        EnrollData.dwValidTempId = 0
                        EnrollData.dwTempIdNumber = 0
                        vStr = !EnrollData
                        vByte = vStr
                        EnrollData.dwValidFp1 = IIf(IsNull(EnrollData.dwValidFp1), 0, EnrollData.dwValidFp1)
                        EnrollData.dwValidFp2 = IIf(IsNull(EnrollData.dwValidFp2), 0, EnrollData.dwValidFp2)
                        CopyMemory EnrollData, vByte(0), ENROLL_DATA_SIZE
                    End If
                End With
                
                If (bolUserHaveFP Or IsNumeric(strCard)) Then
                    EnrollNumber = Val(strID)
                    If EnrollNumber <> 0 Then
                        'level
                        If (strType = "M") Or (UCase(strType) = "MASTER") Then
                            EnrollData.dwManager = 1
                        Else
                            EnrollData.dwManager = 0
                        End If
                       
                        If strCard = "-" Then strCard = ""
                        If strCard = "&nbsp;" Then strCard = ""
                        If Left(strCard, 1) = "-" Then strCard = Mid(strCard, 2, 12)
                                        
                        If Len(Trim$(strCard)) <> 0 And IsNumeric(strCard) Then
                            EnrollData.dwValidCard = 1
                            EnrollData.dwCardData(0) = strCard
                            EnrollData.dwCardData(1) = 0
                        End If
                        
                        CopyMemory EnrollDataArray(0), EnrollData, ENROLL_DATA_SIZE
                        bRet = SFC3KPC1.SetEnrollData(CLng(strNID), EnrollNumber, EnrollDataArray(0))
                        
                        'sending Timezone
                        intTZ1 = IIf(CInt(Left(strTZ1, 1) = "0"), 0, Left(strTZ1, 1))
                        intTZ2 = IIf((Right(strTZ2, 1) = "0"), 0, Right(strTZ2, 1))
                        
                        UserInfo.dwTzone1 = Val(intTZ1)
                        UserInfo.dwTzone2 = Val(intTZ2)
                        If bolIDOnly = "No" Then
                           UserInfo.dwAccessMode = 0
                        Else
                           UserInfo.dwAccessMode = 1
                        End If
                        
                        'CopyMemory UserInfoArray(0), UserInfo, USER_INFO_SIZE * 4
                        'bRet = SFC3KPC1.SetUserInfo(CLng(strNID), Val(EnrollNumber), UserInfoArray(0))
                        'bRet = SFC3KPC1.ModifyPrivilege(CLng(strNID), Val(EnrollNumber), EnrollData.dwManager)
                                    
                        'sukses
                        Open strPathDirTextFile For Append As #1
                            Print #1, "senduser," & strNID & "," & strIP & "," & strID & "," & IIf(bRet, "yes", "no")
                        Close
                        SFC3KPC1.Disconnect (CLng(strNID))
                    Else
                        'sukses
                        Open strPathDirTextFile For Append As #1
                            Print #1, "senduser," & strNID & "," & strIP & "," & strID & ",no"
                        Close
                        SFC3KPC1.Disconnect (CLng(strNID))
                    End If
                End If
        End If
    Else
        'sukses
        Open strPathDirTextFile For Append As #1
           Print #1, "senduser," & strNID & "," & strIP & "," & strID & ",no"
        Close
    End If
End Sub
Sub SendTime(ByVal strNID As String, strIP As String)
strPathDirTextFile = App.Path & "\..\UM\" & Format(Now, "yyyymmdd") & ".dat"

 Call Ping(CStr(strIP), ECHO)
 strStsPing = GetStatusCode(ECHO.Status)
 If strStsPing = "0   [ ip success ]" Then
    bolConnect = SFC3KPC1.ConnectTcpip(CLng(strNID), strIP, "5005", 0)
    If bolConnect = True Then
        bRet = SFC3KPC1.SetDeviceTime(CLng(strNID))
        Open strPathDirTextFile For Append As #1
           Print #1, "sendtime," & strNID & "," & strIP & "," & IIf(bRet, "yes", "no")
        Close
        If bRet Then SFC3KPC1.Disconnect (CLng(strNID))
    End If
End If
End Sub
Sub TimeZone(ByVal strNID As String, strIP As String, strIndex As String)
Dim intArrTZ As Integer
Dim intCnt As Integer
Dim strItem As String

strPathDirTextFile = App.Path & "\..\UM\" & Format(Now, "yyyymmdd") & ".dat"

 Call Ping(CStr(strIP), ECHO)
 strStsPing = GetStatusCode(ECHO.Status)
 If strStsPing = "0   [ ip success ]" Then
    bolConnect = SFC3KPC1.ConnectTcpip(CLng(strNID), strIP, "5005", 0)
    If bolConnect = True Then
        '--------------------------------------------------------------------------------------------
        intArrTZ = Val(strIndex)
        'definisikan array
        Select Case intArrTZ
          Case 1: intArrTZ = 8: Case 9: intArrTZ = 72
          Case 2: intArrTZ = 16: Case 10: intArrTZ = 80
          Case 3: intArrTZ = 24: Case 11: intArrTZ = 88
          Case 4: intArrTZ = 32: Case 12: intArrTZ = 96
          Case 5: intArrTZ = 40: Case 13: intArrTZ = 104
          Case 6: intArrTZ = 48: Case 14: intArrTZ = 112
          Case 7: intArrTZ = 56: Case 15: intArrTZ = 120
          Case 8: intArrTZ = 64: Case 16: intArrTZ = 128
          
          Case 17: intArrTZ = 136: Case 25: intArrTZ = 200
          Case 18: intArrTZ = 144: Case 26: intArrTZ = 208
          Case 19: intArrTZ = 152: Case 27: intArrTZ = 216
          Case 20: intArrTZ = 160: Case 28: intArrTZ = 224
          Case 21: intArrTZ = 168: Case 29: intArrTZ = 232
          Case 22: intArrTZ = 176: Case 30: intArrTZ = 240
          Case 23: intArrTZ = 184: Case 31: intArrTZ = 248
          Case 24: intArrTZ = 192: Case 36: intArrTZ = 256
        End Select
                                
        For intCnt = 1 To 8
            Select Case intCnt
                Case 1
                    strItem = strText_16 'holiday
                    DbTzoneArray(intArrTZ - intCnt).DMask = pubDmaskFromBool( _
                        1, 0, 0, 0, 0, 0, 0, 0)
                        DbTzoneArray(intArrTZ - intCnt).SHour = SetJam1TZ(strText_17)
                        DbTzoneArray(intArrTZ - intCnt).SMin = SetMinute1TZ(strText_17)
                        DbTzoneArray(intArrTZ - intCnt).EHour = SetJam2TZ(strText_17)
                        DbTzoneArray(intArrTZ - intCnt).EMin = SetMinute2TZ(strText_17)
                        DbTzoneArray(intArrTZ - intCnt).Valid = 1
                        pubDmask2Str (DbTzoneArray(intArrTZ - intCnt).DMask)
                        
                        CopyMemory DbTzoneArrayByte(0), DbTzoneArray(0), (DB_TZONE_MAX * DB_TZONE_SIZE * 4)
                        bRet = SFC3KPC1.SetDeviceLongInfo(CLng(strNID), 2, DbTzoneArrayByte(0))
                Case 2
                    strItem = strText_14 'sunday
                    DbTzoneArray(intArrTZ - intCnt).DMask = pubDmaskFromBool( _
                        0, 1, 0, 0, 0, 0, 0, 0)
                        DbTzoneArray(intArrTZ - intCnt).SHour = SetJam1TZ(strText_15)
                        DbTzoneArray(intArrTZ - intCnt).SMin = SetMinute1TZ(strText_15)
                        DbTzoneArray(intArrTZ - intCnt).EHour = SetJam2TZ(strText_15)
                        DbTzoneArray(intArrTZ - intCnt).EMin = SetMinute2TZ(strText_15)
                        DbTzoneArray(intArrTZ - intCnt).Valid = 1
                        pubDmask2Str (DbTzoneArray(intArrTZ - intCnt).DMask)
                        
                        CopyMemory DbTzoneArrayByte(0), DbTzoneArray(0), (DB_TZONE_MAX * DB_TZONE_SIZE * 4)
                        bRet = SFC3KPC1.SetDeviceLongInfo(CLng(strNID), 2, DbTzoneArrayByte(0))
                Case 3
                    strItem = strText_2 'monday
                    DbTzoneArray(intArrTZ - intCnt).DMask = pubDmaskFromBool( _
                        0, 0, 1, 0, 0, 0, 0, 0)
                        DbTzoneArray(intArrTZ - intCnt).SHour = SetJam1TZ(strText_3)
                        DbTzoneArray(intArrTZ - intCnt).SMin = SetMinute1TZ(strText_3)
                        DbTzoneArray(intArrTZ - intCnt).EHour = SetJam2TZ(strText_3)
                        DbTzoneArray(intArrTZ - intCnt).EMin = SetMinute2TZ(strText_3)
                        DbTzoneArray(intArrTZ - intCnt).Valid = 1
                        pubDmask2Str (DbTzoneArray(intArrTZ - intCnt).DMask)
                        
                        CopyMemory DbTzoneArrayByte(0), DbTzoneArray(0), (DB_TZONE_MAX * DB_TZONE_SIZE * 4)
                        bRet = SFC3KPC1.SetDeviceLongInfo(CLng(strNID), 2, DbTzoneArrayByte(0))
                Case 4
                    strItem = strText_4
                    DbTzoneArray(intArrTZ - intCnt).DMask = pubDmaskFromBool( _
                        0, 0, 0, 1, 0, 0, 0, 0)
                        DbTzoneArray(intArrTZ - intCnt).SHour = SetJam1TZ(strText_5)
                        DbTzoneArray(intArrTZ - intCnt).SMin = SetMinute1TZ(strText_5)
                        DbTzoneArray(intArrTZ - intCnt).EHour = SetJam2TZ(strText_5)
                        DbTzoneArray(intArrTZ - intCnt).EMin = SetMinute2TZ(strText_5)
                        DbTzoneArray(intArrTZ - intCnt).Valid = 1
                        pubDmask2Str (DbTzoneArray(intArrTZ - intCnt).DMask)
                        
                        CopyMemory DbTzoneArrayByte(0), DbTzoneArray(0), (DB_TZONE_MAX * DB_TZONE_SIZE * 4)
                        bRet = SFC3KPC1.SetDeviceLongInfo(CLng(strNID), 2, DbTzoneArrayByte(0))
                Case 5
                    strItem = strText_6
                    DbTzoneArray(intArrTZ - intCnt).DMask = pubDmaskFromBool( _
                        0, 0, 0, 0, 1, 0, 0, 0)
                        DbTzoneArray(intArrTZ - intCnt).SHour = SetJam1TZ(strText_7)
                        DbTzoneArray(intArrTZ - intCnt).SMin = SetMinute1TZ(strText_7)
                        DbTzoneArray(intArrTZ - intCnt).EHour = SetJam2TZ(strText_7)
                        DbTzoneArray(intArrTZ - intCnt).EMin = SetMinute2TZ(strText_7)
                        DbTzoneArray(intArrTZ - intCnt).Valid = 1
                        pubDmask2Str (DbTzoneArray(intArrTZ - intCnt).DMask)
                        
                        CopyMemory DbTzoneArrayByte(0), DbTzoneArray(0), (DB_TZONE_MAX * DB_TZONE_SIZE * 4)
                        bRet = SFC3KPC1.SetDeviceLongInfo(CLng(strNID), 2, DbTzoneArrayByte(0))
                Case 6
                    strItem = strText_8
                    DbTzoneArray(intArrTZ - intCnt).DMask = pubDmaskFromBool( _
                        0, 0, 0, 0, 0, 1, 0, 0)
                        DbTzoneArray(intArrTZ - intCnt).SHour = SetJam1TZ(strText_9)
                        DbTzoneArray(intArrTZ - intCnt).SMin = SetMinute1TZ(strText_9)
                        DbTzoneArray(intArrTZ - intCnt).EHour = SetJam2TZ(strText_9)
                        DbTzoneArray(intArrTZ - intCnt).EMin = SetMinute2TZ(strText_9)
                        DbTzoneArray(intArrTZ - intCnt).Valid = 1
                        pubDmask2Str (DbTzoneArray(intArrTZ - intCnt).DMask)
                        
                        CopyMemory DbTzoneArrayByte(0), DbTzoneArray(0), (DB_TZONE_MAX * DB_TZONE_SIZE * 4)
                        bRet = SFC3KPC1.SetDeviceLongInfo(CLng(strNID), 2, DbTzoneArrayByte(0))
                Case 7
                    strItem = strText_10
                    DbTzoneArray(intArrTZ - intCnt).DMask = pubDmaskFromBool( _
                        0, 0, 0, 0, 0, 0, 1, 0)
                        DbTzoneArray(intArrTZ - intCnt).SHour = SetJam1TZ(strText_11)
                        DbTzoneArray(intArrTZ - intCnt).SMin = SetMinute1TZ(strText_11)
                        DbTzoneArray(intArrTZ - intCnt).EHour = SetJam2TZ(strText_11)
                        DbTzoneArray(intArrTZ - intCnt).EMin = SetMinute2TZ(strText_11)
                        DbTzoneArray(intArrTZ - intCnt).Valid = 1
                        pubDmask2Str (DbTzoneArray(intArrTZ - intCnt).DMask)
                        
                        CopyMemory DbTzoneArrayByte(0), DbTzoneArray(0), (DB_TZONE_MAX * DB_TZONE_SIZE * 4)
                        bRet = SFC3KPC1.SetDeviceLongInfo(CLng(strNID), 2, DbTzoneArrayByte(0))
                Case 8
                    strItem = strText_12
                    DbTzoneArray(intArrTZ - intCnt).DMask = pubDmaskFromBool( _
                        0, 0, 0, 0, 0, 0, 0, 1)
                        DbTzoneArray(intArrTZ - intCnt).SHour = SetJam1TZ(strText_13)
                        DbTzoneArray(intArrTZ - intCnt).SMin = SetMinute1TZ(strText_13)
                        DbTzoneArray(intArrTZ - intCnt).EHour = SetJam2TZ(strText_13)
                        DbTzoneArray(intArrTZ - intCnt).EMin = SetMinute2TZ(strText_13)
                        DbTzoneArray(intArrTZ - intCnt).Valid = 1
                        pubDmask2Str (DbTzoneArray(intArrTZ - intCnt).DMask)
                        
                        CopyMemory DbTzoneArrayByte(0), DbTzoneArray(0), (DB_TZONE_MAX * DB_TZONE_SIZE * 4)
                        bRet = SFC3KPC1.SetDeviceLongInfo(CLng(strNID), 2, DbTzoneArrayByte(0))
            End Select
        Next
        '--------------------------------------------------------------------------------------------
        Open strPathDirTextFile For Append As #1
           Print #1, "timezone," & strNID & "," & strIP & "," & strIndex & "," & IIf(bRet, "yes", "no")
        Close
        If bRet Then SFC3KPC1.Disconnect (CLng(strNID))
    End If
End If
End Sub
Sub SendHOLIDAY(ByVal strNID As String, strIP As String, strDate As String)
Dim intArrTZ As Integer
Dim intCnt As Integer
Dim strItem As String
Dim strTanggal As String

strPathDirTextFile = App.Path & "\..\UM\" & Format(Now, "yyyymmdd") & ".dat"

Call Ping(CStr(strIP), ECHO)
strStsPing = GetStatusCode(ECHO.Status)
If strStsPing = "0   [ ip success ]" Then
   bolConnect = SFC3KPC1.ConnectTcpip(CLng(strNID), strIP, "5005", 0)
   If bolConnect = True Then
       strTanggal = Left(strDate, 5)
       
       DbHolidayArray(i).month = Left(strTanggal, 2)
       DbHolidayArray(i).day = Right(strTanggal, 2)
       DbHolidayArray(i).Valid = 1
       CopyMemory DbHolidayArrayByte(0), DbHolidayArray(0), (DB_HOLIDAY_MAX * DB_HOLIDAY_SIZE * 4)
       
       bRet = SFC3KPC1.SetDeviceLongInfo(CLng(strNID), 1, DbHolidayArrayByte(0))
       '--------------------------------------------------------------------------------------------
       Open strPathDirTextFile For Append As #1
          Print #1, "holiday," & strNID & "," & strIP & "," & strDate & "," & IIf(bRet, "yes", "no")
       Close
       If bRet Then SFC3KPC1.Disconnect (CLng(strNID))
   End If
End If
End Sub
Private Function EnrollDataIsEmpty() As Boolean
    If EnrollData.dwValidTempId = 0 And EnrollData.dwValidCard = 0 And _
        EnrollData.dwValidFp1 = 0 And EnrollData.dwValidFp2 = 0 Then
        EnrollDataIsEmpty = True
    Else
        EnrollDataIsEmpty = False
    End If
End Function
