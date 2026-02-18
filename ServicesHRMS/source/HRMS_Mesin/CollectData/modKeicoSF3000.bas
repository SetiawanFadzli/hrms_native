Attribute VB_Name = "modKeicoSF3000"
Public Declare Sub CopyMemory Lib "kernel32" Alias "RtlMoveMemory" (destination As Any, source As Any, ByVal length As Long)
Public Declare Sub Sleep Lib "kernel32" (ByVal dwMilliseconds As Long)

'===================================================================================
Public Const FP_SIZE_COM As Long = (1404 + 12)
Public Const ENROLL_DATA_SIZE As Long = (4 * 8 + FP_SIZE_COM * 2) 'sizeof(EnrollDataType)
Type EnrollDataType
    dwValidTempId As Long
    dwValidCard As Long
    dwValidFp1 As Long
    dwValidFp2 As Long
    dwTempIdNumber As Long
    dwManager As Long
    dwCardData(2 - 1) As Long
    byFpData1(FP_SIZE_COM - 1) As Byte
    byFpData2(FP_SIZE_COM - 1) As Byte
End Type

Public Const USER_INFO_SIZE As Long = 4 'sizeof(UserInfoType)
Type UserInfoType
    dwTzone1 As Long
    dwTzone2 As Long
    dwAccessMode As Long
    dwLimitTime As Long
End Type
'===================================================================================
Public Const GLOG_BY_ID As Long = (&H1&)
Public Const GLOG_BY_CD As Long = (&H2&)
Public Const GLOG_BY_FP As Long = (&H4&)
'
Public Const GLOG_BY_LIMITTIME  As Long = (&H10&)
Public Const GLOG_BY_ANTIPASS   As Long = (&H20&) '?????
Public Const GLOG_BY_TIMEZONE   As Long = (&H40&) '?????
Public Const GLOG_BY_AREA       As Long = (&H80&) '?????
'===================================================================================
Public Const DMASK_HOL As Long = (&H1&)
Public Const DMASK_SUN As Long = (&H2&)
Public Const DMASK_MON As Long = (&H4&)
Public Const DMASK_TUE As Long = (&H8&)
Public Const DMASK_WED As Long = (&H10&)
Public Const DMASK_THU As Long = (&H20&)
Public Const DMASK_FRI As Long = (&H40&)
Public Const DMASK_SAT As Long = (&H80&)
Public Const DMASK_ALL As Long = (&HFF&)

'===================================================================================
Public Const DB_HOLIDAY_SIZE As Long = 4
Public Const DB_HOLIDAY_MAX As Long = 256
Type DB_HOLIDAY
    Valid As Long     '0-Invalid, 1-Valid
    month As Long     '1-12
    day   As Long     '1-31, 1-7
    number As Long    '0-Day is Day, 1-5-Day is Weekday
End Type
Public DbHolidayArray(DB_HOLIDAY_MAX - 1) As DB_HOLIDAY
Public DbHolidayArrayByte(DB_HOLIDAY_MAX * DB_HOLIDAY_SIZE - 1) As Long

'===================================================================================
Public Const DB_TZONE_SIZE As Long = 6
Public Const DB_TZONE_MAX As Long = 2048
Type DB_TZONE
    Valid As Long      '0-Invalid, 1-Valid
    DMask As Long      '1-255-Day Mask
    SHour As Long      '0-23-Start Hour
    SMin  As Long      '0-59-Start Minute
    EHour As Long      '0-23-End Hour
    EMin  As Long      '0-59-End Minute
End Type
Public DbTzoneArray(DB_TZONE_MAX - 1) As DB_TZONE
Public DbTzoneArrayByte(DB_TZONE_MAX * DB_TZONE_SIZE - 1) As Long

'===================================================================================
Public Const DB_DAYLIGHT_SIZE As Long = 6
Public Const DB_DAYLIGHT_MAX As Long = 4

Type DB_DAYLIGHT
    Valid As Long       '0-Invalid, 1-Valid
    year  As Long       '0-99
    month As Long       '1-12
    day   As Long       '1-31
    hour  As Long       '0-23
    min   As Long       '0-59
End Type
Public DbDayLightArray(DB_DAYLIGHT_MAX - 1) As DB_DAYLIGHT
Public DbDayLightArrayByte(DB_DAYLIGHT_MAX * DB_DAYLIGHT_SIZE - 1) As Long

'===================================================================================
Public Const DB_TMODE_SIZE As Long = 7
Public Const DB_TMODE_MAX As Long = 10

Type DB_TMODE
    Valid  As Long       '0-Invalid, 1-Valid
    DMask  As Long       '1-255-Day Mask
    SHour  As Long       '0-23-Start Hour
    SMin   As Long       '0-59-Start Minute
    EHour  As Long       '0-23-End Hour
    EMin   As Long       '0-59-End Minute
    MODE   As Long       '0-14-Door Mode
End Type
Public DbTmodeArray(DB_TMODE_MAX - 1) As DB_TMODE
Public DbTmodeArrayByte(DB_TMODE_MAX * DB_TMODE_SIZE - 1) As Long

'===================================================================================
Public Const DB_BELLTIME_SIZE As Long = 5
Public Const DB_BELLTIME_MAX As Long = 20

Type DB_BELLTIME
    Valid  As Long       '0-Invalid, 1-Valid
    DMask  As Long       '1-255-Day Mask
    SHour  As Long       '0-23-Start Hour
    SMin   As Long       '0-59-Start Minute
    Sec    As Long       '1-255-Interval
End Type
Public DbBellTimeArray(DB_BELLTIME_MAX - 1) As DB_BELLTIME
Public DbBellTimeArrayByte(DB_BELLTIME_MAX * DB_BELLTIME_SIZE - 1) As Long

'===================================================================================
Public Const DB_AUTODOOR_SIZE As Long = 6
Public Const DB_AUTODOOR_MAX As Long = 6

Type DB_AUTODOOR
    Valid  As Long       '0-Invalid, 1-Valid
    DMask  As Long       '0-Invalid, 1-255-Day Mask
    SHour  As Long       '0-23-Start Hour
    SMin   As Long       '0-59-Start Minute
    EHour  As Long       '0-23-End Hour
    EMin   As Long       '0-59-End Minute
End Type
Public DbAutoDoorArray(DB_AUTODOOR_MAX - 1) As DB_AUTODOOR
Public DbAutoDoorArrayByte(DB_AUTODOOR_MAX * DB_AUTODOOR_SIZE - 1) As Long

'===================================================================================
Public Const DB_AUTOKEY_SIZE As Long = 7
Public Const DB_AUTOKEY_MAX As Long = 5

Type DB_AUTOKEY
    Valid  As Long       '0-Invalid, 1-Valid
    DMask  As Long       '0-Invalid, 1-255-Day Mask
    SHour  As Long       '0-23-Start Hour
    SMin   As Long       '0-59-Start Minute
    EHour  As Long       '0-23-End Hour
    EMin   As Long       '0-59-End Minute
    FKey   As Long       '0-39-Function Key
End Type
Public DbAutoKeyArray(DB_AUTOKEY_MAX - 1) As DB_AUTOKEY
Public DbAutoKeyArrayByte(DB_AUTOKEY_MAX * DB_AUTOKEY_SIZE - 1) As Long

'===================================================================================
Public Const DB_FKEY_NONE As Long = 40 '0-39, none - 40
Public Const DB_NOACTKEY_SIZE As Long = 1
Public Const DB_NOACTKEY_MAX As Long = 4

Public DbNoActKeyArray(DB_NOACTKEY_MAX - 1) As Long
Public DbNoActKeyArrayByte(DB_NOACTKEY_MAX * DB_NOACTKEY_SIZE - 1) As Long

Function pubEnabeDevice(Enable As Boolean) As Boolean
    pubEnabeDevice = frmPassword.SFC3KPC1.EnableDevice(gMachineNumber, Enable)
End Function
'===================================================================================
Function pubDmask2Str(DMask As Long) As String
    Dim s As String
    
    s = ""
    If DMask = DMASK_ALL Then
        s = "ALL"
    Else
        If (DMask And DMASK_HOL) = DMASK_HOL Then s = s + "HOL,"
        If (DMask And DMASK_SUN) = DMASK_SUN Then s = s + "SUN,"
        If (DMask And DMASK_MON) = DMASK_MON Then s = s + "MON,"
        If (DMask And DMASK_TUE) = DMASK_TUE Then s = s + "TUE,"
        If (DMask And DMASK_WED) = DMASK_WED Then s = s + "WED,"
        If (DMask And DMASK_THU) = DMASK_THU Then s = s + "THU,"
        If (DMask And DMASK_FRI) = DMASK_FRI Then s = s + "FRI,"
        If (DMask And DMASK_SAT) = DMASK_SAT Then s = s + "SAT,"
    End If
    
    pubDmask2Str = s
End Function
Function pubDmaskFromBool(bHol, bSun, bMon, bTue, bWed, bThu, bFri, bSat As Integer) As Long
    Dim L As Long
    
    L = 0
    If bHol = 1 Then L = (L Or DMASK_HOL)
    If bSun = 1 Then L = (L Or DMASK_SUN)
    If bMon = 1 Then L = (L Or DMASK_MON)
    If bTue = 1 Then L = (L Or DMASK_TUE)
    If bWed = 1 Then L = (L Or DMASK_WED)
    If bThu = 1 Then L = (L Or DMASK_THU)
    If bFri = 1 Then L = (L Or DMASK_FRI)
    If bSat = 1 Then L = (L Or DMASK_SAT)
    
    pubDmaskFromBool = L
End Function
'===================================================================================
Function pubDmask2ComboIndex(DMask As Long) As Integer
    Dim i As Integer
    
    i = 0
    Select Case DMask
        Case DMASK_ALL: i = 0
        Case DMASK_HOL: i = 1
        Case DMASK_SUN: i = 2
        Case (DMASK_HOL Or DMASK_SUN)
            i = 3
        Case DMASK_MON: i = 4
        Case DMASK_TUE: i = 5
        Case DMASK_WED: i = 6
        Case DMASK_THU: i = 7
        Case DMASK_FRI: i = 8
        Case DMASK_SAT: i = 9
        Case (DMASK_MON Or DMASK_TUE Or DMASK_WED Or DMASK_THU Or DMASK_FRI)
            i = 10
        Case (DMASK_MON Or DMASK_TUE Or DMASK_WED Or DMASK_THU Or DMASK_FRI Or DMASK_SAT)
            i = 11
        Case Else: i = 0
    End Select
    
    pubDmask2ComboIndex = i
End Function
Function pubDmask2ComboStr(DMask As Long) As String
    Dim s As String
    
    s = ""
    Select Case DMask
        Case DMASK_ALL: s = "All Day"
        Case DMASK_HOL: s = "Holiday"
        Case DMASK_SUN: s = "Sunday"
        Case (DMASK_HOL Or DMASK_SUN)
            s = "Holiday+Sunday"
        Case DMASK_MON: s = "Monday"
        Case DMASK_TUE: s = "Tuesday"
        Case DMASK_WED: s = "Wednesday"
        Case DMASK_THU: s = "Thursday"
        Case DMASK_FRI: s = "Friday"
        Case DMASK_SAT: s = "Saturday"
        Case (DMASK_MON Or DMASK_TUE Or DMASK_WED Or DMASK_THU Or DMASK_FRI)
            s = "Monday-Friday"
        Case (DMASK_MON Or DMASK_TUE Or DMASK_WED Or DMASK_THU Or DMASK_FRI Or DMASK_SAT)
            s = "Monday-Saturday"
        Case Else: s = pubDmask2Str(DMask)
    End Select
    
    pubDmask2ComboStr = s
End Function
Function pubDmaskFromComboBool(nComboIndex As Integer) As Long
    Dim L As Long
    
    L = 0
    Select Case nComboIndex
        Case 0: L = DMASK_ALL
        Case 1: L = DMASK_HOL
        Case 2: L = DMASK_SUN
        Case 3: L = (DMASK_HOL Or DMASK_SUN)
        Case 4: L = DMASK_MON
        Case 5: L = DMASK_TUE
        Case 6: L = DMASK_WED
        Case 7: L = DMASK_THU
        Case 8: L = DMASK_FRI
        Case 9: L = DMASK_SAT
        Case 10: L = (DMASK_MON Or DMASK_TUE Or DMASK_WED Or DMASK_THU Or DMASK_FRI)
        Case 11: L = (DMASK_MON Or DMASK_TUE Or DMASK_WED Or DMASK_THU Or DMASK_FRI Or DMASK_SAT)
        Case Else: L = 0
    End Select
    
    pubDmaskFromComboBool = L
End Function
'===================================================================================


Function pubGetErrorString() As String
   
   Dim vErrorCode As Long
   frmPassword.SFC3KPC1.GetLastError vErrorCode
   
   Select Case vErrorCode
        Case 0
            pubGetErrorString = "No Error"
        Case 1
            pubGetErrorString = "Can 't open com port"
        Case 2
            pubGetErrorString = "Can 't set com port"
        Case 3
            pubGetErrorString = "Error in creating socket"
        Case 4
            pubGetErrorString = "Error in setting socket option"
        Case 5
            pubGetErrorString = "Error in connecting"
        Case 6
            pubGetErrorString = "Error in reconnecting"
        Case 7
            pubGetErrorString = "The Password (or the machine ID) is incorrect"
        Case 8
            pubGetErrorString = "Error in allocating memory in socket dll"
        Case 101
            pubGetErrorString = "Can 't send data to device"
        Case 102
            pubGetErrorString = "Can 't read data from device"
        Case 103
            pubGetErrorString = "Error in parameter"
        Case 104
            pubGetErrorString = "Invalid Data"
        Case 105
            pubGetErrorString = "The scope of data is incorrect"
        Case 501
            pubGetErrorString = "Can't operate the device properly (or none data)"
        Case 502
            pubGetErrorString = "All data have been read"
        Case 503
            pubGetErrorString = "Double access to FP(or CARD) data"
        Case 504
            pubGetErrorString = "Error in allocating memory in device"
    End Select
End Function
Function Base2Dec(BaseNum As String, ByVal Base) As String
    Dim BN As Double
    Dim i As Double
    Dim j As Double
    
    BN = 0
    j = 1
    
    'Step from Right to Left of the numbers
    For i = Len(BaseNum) To 1 Step -1
        'Determine what number we are dealing with then
        'multiply its value by the power of the Base Type
        'then add it to the total resulting value
        Select Case UCase(Mid(BaseNum, i, 1))
            Case "0"
                BN = BN + j * 0
            Case "1"
                BN = BN + j * 1
            Case "2"
                BN = BN + j * 2
            Case "3"
                BN = BN + j * 3
            Case "4"
                BN = BN + j * 4
            Case "5"
                BN = BN + j * 5
            Case "6"
                BN = BN + j * 6
            Case "7"
                BN = BN + j * 7
            Case "8"
                BN = BN + j * 8
            Case "9"
                BN = BN + j * 9
            Case "A"
                BN = BN + j * 10
            Case "B"
                BN = BN + j * 11
            Case "C"
                BN = BN + j * 12
            Case "D"
                BN = BN + j * 13
            Case "E"
                BN = BN + j * 14
            Case "F"
                BN = BN + j * 15
        End Select
        'Multiply our Base Type Power times the Base to get our next power
        j = j * Base
    Next i
    
    'Return our new number in Decimal format
    Base2Dec = Trim(Str(BN))
End Function

Function Dec2Base(ByVal DecNum, ByVal Base) As String
    Dim NHD As Double
    Dim HN As String
    
    'Convert until done
    While DecNum <> 0
        'Get the largest number of the Base Type
        NHD = DecNum - (Int(DecNum / Base) * Base)
        'Find it's converted Base number then concatenate
        'to the beginning of the resulting string
        HN = Mid("0123456789ABCDEF", NHD + 1, 1) & HN
        'Subtract the amount we converted
        DecNum = Int(DecNum / Base)
    Wend
    
    'Return our new number in the requested Base Type
    Dec2Base = HN
End Function



