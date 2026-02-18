Attribute VB_Name = "MODfUNCTION"

Function AnalyzeData(bolValid As Boolean) As Integer
Dim intCnt As Integer

    On Error Resume Next
    
    AnalyzeData = 0
    For intCnt = LBound(arrData) To UBound(arrData)
      Select Case intCnt
         Case 0
            strNID = arrData(0)
         Case 1
            strIP = arrData(1)
         Case 2
            strPort = arrData(2)
         Case 3
            strMode = arrData(3)
         Case 4
            strName = arrData(4)
         Case 5
            strSyncTime = arrData(5)
      End Select
    Next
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
  End
  Exit Function
End Function
