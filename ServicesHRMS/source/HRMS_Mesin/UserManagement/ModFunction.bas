Attribute VB_Name = "MODfUNCTION"

Function AnalyzeData(bolValid As Boolean) As Integer
Dim intCnt As Integer

    On Error Resume Next
    
    'reset memory
    strCommand = "": strNID = "": strIP = ""
    strText_1 = "": strText_2 = "": strText_3 = "": strText_4 = "": strText_5 = "": strText_6 = "": strText_7 = "": strText_8 = "": strText_9 = "": strText_10 = ""
    strText_11 = "": strText_12 = "": strText_13 = "": strText_14 = "": strText_15 = "": strText_16 = "": strText_17 = ""
    
    AnalyzeData = 0
    For intCnt = LBound(arrData) To UBound(arrData)
      Select Case intCnt
         Case 0
            strCommand = arrData(0)
         Case 1
            strNID = arrData(1)
         Case 2
            strIP = arrData(2)
         Case 3
            strText_1 = arrData(3)
         Case 4
            strText_2 = arrData(4)
         Case 5
            strText_3 = arrData(5)
         Case 6
            strText_4 = arrData(6)
         Case 7
            strText_5 = arrData(7)
         Case 8
            strText_6 = arrData(8)
         Case 9
            strText_7 = arrData(9)
         Case 10
            strText_8 = arrData(10)
         Case 11
            strText_9 = arrData(11)
         Case 12
            strText_10 = arrData(12)
         Case 13
            strText_11 = arrData(13)
         Case 14
            strText_12 = arrData(14)
         Case 15
            strText_13 = arrData(15)
         Case 16
            strText_14 = arrData(16)
         Case 17
            strText_15 = arrData(17)
         Case 18
            strText_16 = arrData(18)
         Case 19
            strText_17 = arrData(19)
      End Select
    Next
End Function
Function SetJam1TZ(ByVal strJam As String) As String
Dim i As Integer
Dim strTemp As String
Dim strTemp2 As String

strTemp = "": strTemp2 = ""
For i = 1 To Len(strJam)
  strTemp = Mid(strJam, i, 1)
  If strTemp = ":" Then SetJam1TZ = (strTemp2): Exit For
  strTemp2 = strTemp2 & strTemp
Next
SetJam1TZ = (strTemp2)
End Function

Function SetJam2TZ(ByVal strJam As String) As String
Dim i As Integer
Dim strTemp As String
Dim strTemp2 As String

strTemp = "": strTemp2 = ""
For i = 7 To Len(strJam)
  strTemp = Mid(strJam, i, 1)
  If strTemp = ":" Then SetJam2TZ = (strTemp2): Exit For
  strTemp2 = strTemp2 & strTemp
Next
SetJam2TZ = (strTemp2)
End Function

Function SetMinute1TZ(ByVal strJam As String) As String
Dim i As Integer
Dim strTemp As String
Dim strTemp2 As String

strTemp = "": strTemp2 = ""
For i = 4 To Len(strJam)
  strTemp = Mid(strJam, i, 1)
  If strTemp = ":" Or strTemp = "-" Then SetMinute1TZ = (strTemp2): Exit For
  strTemp2 = strTemp2 & strTemp
Next
SetMinute1TZ = (strTemp2)
End Function

Function SetMinute2TZ(ByVal strJam As String) As String
Dim i As Integer
Dim strTemp As String
Dim strTemp2 As String

strTemp = "": strTemp2 = ""
For i = 10 To Len(strJam)
  strTemp = Mid(strJam, i, 1)
  If strTemp = ":" Then SetMinute2TZ = (strTemp2): Exit For
  strTemp2 = strTemp2 & strTemp
Next
SetMinute2TZ = (strTemp2)
End Function
Public Function CheckFileRunHRMS(ByVal processName As String) As Boolean
        
        On Error GoTo errHandler
         
         Dim oWMI
         Dim Ret
         Dim sService
         Dim oWMIServices
         Dim oWMIService
         Dim oServices
         Dim oService
         Dim servicename
         Dim intI As Double
         
          CheckFileRunHRMS = False
          Set oWMI = GetObject("winmgmts:")
          Set oServices = oWMI.InstancesOf("win32_process")

          For Each oService In oServices
                 
                 servicename = LCase(Trim(CStr(oService.Name) & ""))
                 
                 If InStr(1, servicename, LCase(processName), vbBinaryCompare) > 0 Then
                    CheckFileRunHRMS = True
                    Exit For
                 End If
          Next
          Set oServices = Nothing
          Set oWMI = Nothing
          
          If CheckFileRunHRMS = False Then
            End
          End If
 Exit Function
errHandler:
  Err.Clear
  Exit Function
End Function


