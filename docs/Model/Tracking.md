# Tracking

Search events with `created >= 1798758000` (2027-01-01 Europe/Berlin) require
`searchId` in the receiver API. It is optional for historical events and
Request/Investigation events. Use 1–64 ASCII characters: letters, digits, `.`,
`_`, `:`, `-`, beginning with a letter or digit. All notifications of a search
share the same ID and timestamp, including retries.

## Properties
Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **int** |  | [optional] 
**apiKey** | **string** | API key. | [optional] 
**customerId** | **string** | Customer Id. | [optional] 
**institutionName** | **string** | Institution Name. | [optional] 
**institutionId** | **string** | Institution Id. | [optional] 
**clientIP** | **string** |  | [optional] 
**userAgent** | **string** |  | 
**platform** | **string** |  | 
**docDatabase** | **string** |  | [optional] 
**searchId** | **string** | Shared ID of one executed search, reused across product notifications and retries. New searches get new IDs; not a session ID or a 30-second query hash. | [optional]
**trackingEvent** | **string** |  | 
**documentId** | **string** |  | [optional] 
**parentId** | **string** |  | [optional] 
**documentUrl** | **string** |  | [optional] 
**documentTitle** | **string** |  | [optional] 
**parentTitle** | **string** |  | [optional] 
**chapter** | **string** |  | [optional] 
**author** | **string** |  | [optional] 
**publisher** | **string** |  | [optional] 
**publisherId** | **string** | Publisher Id. | [optional] 
**issnPrint** | **string** | Print International Standard Serial Number. | [optional] 
**issnOnline** | **string** | Online International Standard Serial Number. | [optional] 
**isbn** | **string** | International Standard Book Number. | [optional] 
**isan** | **string** | International Standard Audiovisual Number. | [optional] 
**ismn** | **string** | International Standard Music Number. | [optional] 
**isrc** | **string** | The International Standard Recording Code. | [optional] 
**istc** | **string** | International Standard Text Code. | [optional] 
**doi** | **string** | Digital Object Identifier. | [optional] 
**proprietaryId** | **string** |  | [optional] 
**accessMethod** | **string** |  | [optional] 
**accessType** | **string** |  | [optional] 
**dataType** | **string** |  | [optional] 
**sectionType** | **string** |  | [optional] 
**yop** | **string** |  | [optional] 
**sessionId** | **string** |  | 
**created** | **int** |  | 
**trackingDate** | [**\DateTime**](\DateTime.md) |  | [optional] 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


