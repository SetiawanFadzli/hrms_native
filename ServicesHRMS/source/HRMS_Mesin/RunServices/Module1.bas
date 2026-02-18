Attribute VB_Name = "Module1"
Option Explicit

'**************************************************
'* NT Service sample                              *
'* © 2000-2001 Sergey Merzlikin                   *
'* http://smsoft.chat.ru                          *
'* e-mail: smsoft@chat.ru                         *
'**************************************************

Public Const Service_Name = "HRMSTerminal"
Public Const INFINITE = -1&      '  Infinite timeout
Private Const WAIT_TIMEOUT = 258&

Public Type OSVERSIONINFO
    dwOSVersionInfoSize As Long
    dwMajorVersion As Long
    dwMinorVersion As Long
    dwBuildNumber As Long
    dwPlatformId As Long
    szCSDVersion(1 To 128) As Byte      '  Maintenance string for PSS usage
End Type
Public Declare Function GetPrivateProfileString Lib "kernel32" Alias "GetPrivateProfileStringA" (ByVal lpApplicationName As String, ByVal lpKeyName As Any, ByVal lpDefault As String, ByVal lpReturnedString As String, ByVal nSize As Long, ByVal lpFileName As String) As Long
Public Declare Function WritePrivateProfileString Lib "kernel32" Alias "WritePrivateProfileStringA" (ByVal lpApplicationName As String, ByVal lpKeyName As Any, ByVal lpString As Any, ByVal lpFileName As String) As Long

Public Const VER_PLATFORM_WIN32_NT = 2&

Private Declare Function GetVersionEx Lib "kernel32" Alias "GetVersionExA" (lpVersionInformation As OSVERSIONINFO) As Long
Private Declare Function MessageBox Lib "user32" Alias "MessageBoxA" (ByVal hwnd As Long, ByVal lpText As String, ByVal lpCaption As String, ByVal wType As Long) As Long

Public hStopEvent As Long, hStartEvent As Long, hStopPendingEvent
Public IsNT As Boolean, IsNTService As Boolean
Public servicename() As Byte, ServiceNamePtr As Long

Const PROCESS_QUERY_INFORMATION = 1024
Const PROCESS_VM_READ = 16

Type PROCESS_MEMORY_COUNTERS
    cb As Long
    PageFaultCount As Long
    PeakWorkingSetSize As Long
    WorkingSetSize As Long
    QuotaPeakPagedPoolUsage As Long
    QuotaPagedPoolUsage As Long
    QuotaPeakNonPagedPoolUsage As Long
    QuotaNonPagedPoolUsage As Long
    PagefileUsage As Long
    PeakPagefileUsage As Long
End Type

Private Const TH32CS_SNAPPROCESS = &H2
Private Const INVALID_HANDLE = &HFFFFFFFF
Private Const MAX_PATH As Long = 260

Private Type PROCESSENTRY32
  dwSize As Long
  cntUsage As Long
  th32ProcessID As Long
  th32DefaultHeapID As Long
  th32ModuleID As Long
  cntThreads As Long
  th32ParentProcessID As Long
  pcPriClassBase As Long
  dwFlags As Long
  szexeFile As String * MAX_PATH
End Type

Private Declare Function CreateToolhelp32Snapshot Lib "kernel32" _
   (ByVal lFlags As Long, ByVal lProcessID As Long) As Long
   
Private Declare Function Process32First Lib "kernel32" _
  (ByVal hSnapshot As Long, _
   uProcess As PROCESSENTRY32) As Long

Private Declare Function Process32Next Lib "kernel32" _
  (ByVal hSnapshot As Long, _
   uProcess As PROCESSENTRY32) As Long

Private Declare Sub CloseHandle Lib "kernel32" _
  (ByVal hPass As Long)

Public Declare Sub Sleep Lib "kernel32" (ByVal dwMilliseconds As Long)

Public PDHQuery As clsPDHQuery
Public BolCounter As Boolean


Public BOLDelay As Boolean
Public bolJalan As Boolean

Sub Main()
Dim hnd As Long
Dim h(0 To 1) As Long
Dim l As Long
Dim intC As Integer
Dim b As Boolean
    
    

    If App.PrevInstance Then Exit Sub
    
    bolJalan = False
    IsNT = CheckIsNT()
    ' Creating events
    hStopEvent = CreateEvent(0, 1, 0, vbNullString)
    hStopPendingEvent = CreateEvent(0, 1, 0, vbNullString)
    hStartEvent = CreateEvent(0, 1, 0, vbNullString)
    servicename = StrConv(Service_Name, vbFromUnicode)
    ServiceNamePtr = VarPtr(servicename(LBound(servicename)))
    
    If IsNT Then
        ' Trying to start service
        hnd = StartAsService
        h(0) = hnd
        h(1) = hStartEvent
        ' Waiting for one of two events: sucsessful service start (1) or
        ' terminaton of service thread (0)
        'Do
            If Not CheckFileHRMSTerminal("KeicoHRMS.exe") Then
                Shell App.Path & "\KeicoHRMS.exe"
            End If
            
            If Not CheckFileHRMSTerminal("UM.exe") Then
                Shell App.Path & "\UM.exe"
            End If

            Sleep 5000
        'Loop While WaitForSingleObject(hStopPendingEvent, 1000) = WAIT_TIMEOUT
        IsNTService = WaitForMultipleObjects(2&, h(0), 0&, INFINITE) = 1&
'        If Not IsNTService Then
'            CloseHandle hnd
'
'            'MsgBox "This program must be started as service."
'            'MessageBox 0&, "This program must be started as a service.", App.Title, vbInformation Or vbOKOnly Or vbMsgBoxSetForeground
'        End If
    Else
        MessageBox 0&, "This program is only for Windows NT/2000/XP.", App.Title, vbInformation Or vbOKOnly Or vbMsgBoxSetForeground
    End If
    
    If IsNTService Then
        ' ******************
        ' Here you may initialize and start service's objects
        ' These objects must be event-driven and must return control
        ' immediately after starting.
        ' ******************
        SetServiceState SERVICE_RUNNING
        App.LogEvent "HRMSTerminal Start"
        
        Do
            If Not CheckFileHRMSTerminal("KeicoHRMS.exe") Then
                Shell App.Path & "\KeicoHRMS.exe"
            End If
            
            If Not CheckFileHRMSTerminal("UM.exe") Then
                Shell App.Path & "\UM.exe"
            End If

            Sleep 5000
        Loop While WaitForSingleObject(hStopPendingEvent, 1000) = WAIT_TIMEOUT
           
        SetServiceState SERVICE_STOPPED
        App.LogEvent "HRMSTerminal stopped"
        SetEvent hStopEvent
        ' Waiting for service thread termination
        WaitForSingleObject hnd, INFINITE
        CloseHandle hnd
    End If
    CloseHandle hStopEvent
    CloseHandle hStartEvent
    CloseHandle hStopPendingEvent
End Sub
' CheckIsNT() returns True, if the program runs
' under Windows NT or Windows 2000, and False
' otherwise.
Public Function CheckIsNT() As Boolean
    Dim OSVer As OSVERSIONINFO
    OSVer.dwOSVersionInfoSize = LenB(OSVer)
    GetVersionEx OSVer
    CheckIsNT = OSVer.dwPlatformId = VER_PLATFORM_WIN32_NT
End Function
Public Function CheckFileHRMSTerminal(ByVal processName As String) As Boolean
        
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
         
          CheckFileHRMSTerminal = False
          Set oWMI = GetObject("winmgmts:")
          Set oServices = oWMI.InstancesOf("win32_process")

          For Each oService In oServices
                 
                 servicename = LCase(Trim(CStr(oService.Name) & ""))
                 
                 If InStr(1, servicename, LCase(processName), vbBinaryCompare) > 0 Then
                    CheckFileHRMSTerminal = True
                    Exit For
                 End If
          Next
          Set oServices = Nothing
          Set oWMI = Nothing
          
 Exit Function
errHandler:
  Err.Clear
  Exit Function
End Function


